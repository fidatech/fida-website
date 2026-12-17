<?php
// Remakes the main cash account as id 1 from the cash account the user made again (id 65):
// every row pointing to 65 points to 1, then 65 is deleted. "inspect" only reads.
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$mode = $argv[1] ?? 'inspect';
$from = 65;
$to = 1;
$db = DB::getDatabaseName();
$cols = DB::select("SELECT TABLE_NAME t, COLUMN_NAME c FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = ? AND COLUMN_NAME LIKE '%account_id'
    AND COLUMN_NAME NOT IN ('account_category_id','account_sub_category_id','create_account_sub_category_id') ORDER BY TABLE_NAME", [$db]);

function show($label) {
    global $cols, $from, $to;
    echo "== $label\n";
    foreach ([$to, $from] as $id) {
        $a = DB::table('accounts')->find($id);
        echo "account $id: ".($a ? json_encode(['name' => $a->name, 'code' => $a->code, 'is_safe' => $a->is_safe, 'sub' => $a->account_sub_category_id, 'active' => $a->is_active]) : 'none')."\n";
    }
    foreach ($cols as $col) {
        $n65 = DB::table($col->t)->where($col->c, $from)->count();
        $n1 = DB::table($col->t)->where($col->c, $to)->count();
        if ($n65 || $n1) echo "{$col->t}.{$col->c}: to 65 = $n65, to 1 = $n1\n";
    }
    echo "safes: ".json_encode(DB::table('accounts')->where('is_safe', 1)->pluck('name', 'id'))."\n";
}

show('before');
if ($mode !== 'apply') exit;

DB::transaction(function () use ($cols, $from, $to) {
    if (DB::table('accounts')->find($to)) throw new RuntimeException('account 1 exists already');
    $a = (array) DB::table('accounts')->lockForUpdate()->find($from);
    if (! $a) throw new RuntimeException('account 65 not found');
    $code = $a['code'];
    DB::table('accounts')->where('id', $from)->update(['code' => $code.'-merged']);
    $a['id'] = $to;
    // the main cash account as it was made at the start
    $a['code'] = DB::table('accounts')->where('code', 'CASH100')->exists() ? $code : 'CASH100';
    $a['name'] = 'Main Cash';
    $a['account_sub_category_id'] = 5;
    $a['is_safe'] = 1;
    $a['is_active'] = 1;
    if (array_key_exists('bi_icon', $a)) $a['bi_icon'] = 'bi-cash';
    if (array_key_exists('uuid', $a)) $a['uuid'] = null;
    $a['updated_at'] = now();
    DB::table('accounts')->insert($a);
    foreach ($cols as $col) {
        $set = [$col->c => $to];
        if (Schema::hasColumn($col->t, 'updated_at')) $set['updated_at'] = now();
        $n = DB::table($col->t)->where($col->c, $from)->update($set);
        if ($n) echo "moved {$col->t}.{$col->c}: $n\n";
    }
    DB::table('accounts')->where('id', $from)->delete();
});
show('after');
