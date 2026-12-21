<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateLeadRequest;
use App\Models\Lead;
use App\Models\LeadBlock;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LeadController extends Controller
{
    public const STATUSES = ['new', 'contacted', 'qualified', 'proposal', 'won', 'lost', 'spam'];

    public function index(Request $request): View
    {
        $status = (string) $request->string('status');
        $inSpam = $status === 'spam';

        $leads = Lead::query()
            ->with('assignee')
            ->when($status !== '', fn ($query) => $query->where('status', $status), fn ($query) => $query->where('status', '!=', 'spam'))
            ->when($request->filled('search'), fn ($query) => $query->where(function ($query) use ($request): void {
                $term = '%'.(string) $request->string('search')->trim().'%';
                $query->where('name', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('phone', 'like', $term)
                    ->orWhere('company', 'like', $term)
                    ->orWhere('message', 'like', $term);
            }))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        $counts = [
            'pipeline' => Lead::query()->where('status', '!=', 'spam')->count(),
            'new' => Lead::query()->where('status', 'new')->count(),
            'spam' => Lead::query()->where('status', 'spam')->count(),
        ];

        $blocks = $inSpam ? LeadBlock::query()->latest()->limit(100)->get() : collect();

        return view('admin.leads.index', [
            'leads' => $leads,
            'counts' => $counts,
            'inSpam' => $inSpam,
            'blocks' => $blocks,
            'statuses' => self::STATUSES,
        ]);
    }

    public function show(Request $request, Lead $lead): View
    {
        $lead->load('assignee');

        $assignees = User::query()
            ->where('active', true)
            ->whereIn('role', ['super_admin', 'sales'])
            ->orderBy('name')
            ->get(['id', 'name', 'role']);

        $data = ['lead' => $lead, 'assignees' => $assignees, 'statuses' => self::STATUSES, 'back' => $this->back($request)];

        // The pipeline opens leads in a modal and loads just the detail panel.
        if ($request->boolean('modal')) {
            return view('admin.leads.partials.detail', $data + ['inModal' => true]);
        }

        return view('admin.leads.show', $data);
    }

    public function update(UpdateLeadRequest $request, Lead $lead): RedirectResponse
    {
        $data = $request->validated();

        if (! in_array($data['status'], ['new', 'spam'], true) && ! $lead->contacted_at) {
            $data['contacted_at'] = now();
        }

        $lead->update($data);

        return redirect($this->back($request, route('admin.leads.show', $lead)))->with('success', 'Opportunity updated.');
    }

    public function destroy(Request $request, Lead $lead): RedirectResponse
    {
        abort_unless($request->user()?->role === 'super_admin', 403);

        $lead->delete();

        return redirect($this->back($request))->with('success', 'Lead permanently deleted.');
    }

    /** Applies one action to the selected leads: mark as spam, block senders, restore or delete. */
    public function bulk(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'action' => ['required', Rule::in(['spam', 'spam_block', 'not_spam', 'delete'])],
            'ids' => ['required', 'array', 'min:1', 'max:500'],
            'ids.*' => ['integer'],
        ]);

        abort_if($data['action'] === 'delete' && $request->user()?->role !== 'super_admin', 403);

        $leads = Lead::query()->whereKey($data['ids'])->get();
        $count = $leads->count();

        $message = match ($data['action']) {
            'spam' => $this->markSpam($leads),
            'spam_block' => $this->markSpam($leads, block: true, userId: $request->user()?->id),
            'not_spam' => $this->restore($leads),
            'delete' => $this->delete($leads),
        };

        return redirect($this->back($request))->with('success', sprintf($message, $count, $count === 1 ? 'y' : 'ies'));
    }

    public function emptySpam(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->role === 'super_admin', 403);

        $deleted = Lead::query()->where('status', 'spam')->delete();

        return redirect()->route('admin.leads.index', ['status' => 'spam'])
            ->with('success', $deleted.' spam enquir'.($deleted === 1 ? 'y' : 'ies').' permanently deleted.');
    }

    public function unblock(LeadBlock $block): RedirectResponse
    {
        $block->delete();

        return redirect()->route('admin.leads.index', ['status' => 'spam'])
            ->with('success', 'Unblocked '.$block->value.'. Their next enquiry will be checked normally.');
    }

    private function markSpam($leads, bool $block = false, ?int $userId = null): string
    {
        Lead::query()->whereKey($leads->modelKeys())->update(['status' => 'spam']);

        if (! $block) {
            return '%d enquir%s moved to spam.';
        }

        LeadBlock::blockSendersOf($leads, $userId);

        return '%d enquir%s moved to spam. Their senders are blocked, so new messages from them go straight to spam.';
    }

    private function restore($leads): string
    {
        Lead::query()->whereKey($leads->modelKeys())->update(['status' => 'new']);

        foreach ($leads as $lead) {
            LeadBlock::query()->where(function ($query) use ($lead): void {
                $query->whereRaw('1 = 0');
                if ($lead->email) {
                    $query->orWhere(fn ($q) => $q->where('type', 'email')->where('value', LeadBlock::normalize('email', $lead->email)));
                }
                if ($lead->phone) {
                    $query->orWhere(fn ($q) => $q->where('type', 'phone')->where('value', LeadBlock::normalize('phone', $lead->phone)));
                }
                if ($lead->ip_address) {
                    $query->orWhere(fn ($q) => $q->where('type', 'ip')->where('value', $lead->ip_address));
                }
            })->delete();
        }

        return '%d enquir%s moved back to the pipeline.';
    }

    private function delete($leads): string
    {
        Lead::query()->whereKey($leads->modelKeys())->delete();

        return '%d enquir%s permanently deleted.';
    }

    /** Returns to the pipeline view the action came from (keeps filters and page), never off-site. */
    private function back(Request $request, ?string $fallback = null): string
    {
        $back = (string) $request->input('back', '');
        $index = route('admin.leads.index');

        return str_starts_with($back, $index) ? $back : ($fallback ?? $index);
    }
}
