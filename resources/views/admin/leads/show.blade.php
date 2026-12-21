@extends('layouts.admin')

@section('title', 'Lead · '.$lead->name)
@section('eyebrow', 'Pipeline / opportunity #'.str_pad((string) $lead->id, 4, '0', STR_PAD_LEFT))

@section('content')
    <section class="editor-heading lead-heading">
        <div><a href="{{ $back }}">← Opportunity pipeline</a></div>
    </section>

    <section class="console-card">
        @include('admin.leads.partials.detail')
    </section>
@endsection
