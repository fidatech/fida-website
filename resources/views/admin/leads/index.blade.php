@extends('layouts.admin')

@section('title', $inSpam ? 'Spam enquiries' : 'Opportunity pipeline')
@section('eyebrow', 'Customers / website enquiries')

@php($isSuperAdmin = auth()->user()->role === 'super_admin')

@section('content')
    <section class="page-heading">
        <div><small class="section-code">01 / WEBSITE ENQUIRIES</small><h1>{{ $inSpam ? 'Spam' : 'Opportunity pipeline' }}</h1><p>{{ $inSpam ? 'Enquiries caught by the spam check or marked by hand. They send no notifications.' : 'Click an enquiry to read it, update its stage or delete it.' }}</p></div>
        <div class="heading-stat"><small>NEW</small><strong>{{ $counts['new'] }}</strong></div>
    </section>

    <nav class="lead-tabs" aria-label="Enquiry folders">
        <a href="{{ route('admin.leads.index') }}" @class(['active' => ! $inSpam]) @if(! $inSpam) aria-current="page" @endif>Pipeline <span>{{ $counts['pipeline'] }}</span></a>
        <a href="{{ route('admin.leads.index', ['status' => 'spam']) }}" @class(['active' => $inSpam]) @if($inSpam) aria-current="page" @endif>Spam <span>{{ $counts['spam'] }}</span></a>
    </nav>

    <section class="console-card table-card">
        <form class="filter-bar" method="GET">
            <label class="search-field"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg><input name="search" value="{{ request('search') }}" placeholder="Search name, company, email, phone or message…"></label>
            @if($inSpam)
                <input type="hidden" name="status" value="spam">
            @else
                <select name="status"><option value="">All stages</option>@foreach(array_diff($statuses, ['spam']) as $status)<option value="{{ $status }}" @selected(request('status') === $status)>{{ Str::headline($status) }}</option>@endforeach</select>
            @endif
            <button class="console-button console-button-quiet" type="submit">Filter</button>
        </form>

        <form id="lead-bulk" class="lead-bulk-bar" method="POST" action="{{ route('admin.leads.bulk') }}" data-lead-bulk>
            @csrf
            <input type="hidden" name="back" value="{{ request()->fullUrl() }}">
            <span data-lead-bulk-count>Select enquiries to act on several at once</span>
            @if($inSpam)
                <button class="console-button console-button-quiet" type="submit" name="action" value="not_spam" disabled>Not spam, restore</button>
            @else
                <button class="console-button console-button-quiet" type="submit" name="action" value="spam" disabled>Mark as spam</button>
                <button class="console-button console-button-quiet" type="submit" name="action" value="spam_block" disabled title="Also sends future messages from these emails, phones and IP addresses straight to spam">Spam: block senders</button>
            @endif
            @if($isSuperAdmin)
                <button class="console-button console-button-danger" type="submit" name="action" value="delete" disabled data-confirm="Permanently delete the selected enquiries? This cannot be undone.">Delete</button>
            @endif
        </form>

        <div class="console-table-wrap">
            <table class="console-table lead-table">
                <thead><tr><th class="lead-check"><input type="checkbox" aria-label="Select all on this page" data-lead-select-all></th><th>Opportunity</th><th>Message</th><th>Contact</th><th>Owner</th><th>Stage</th><th>Received</th><th></th></tr></thead>
                <tbody>
                    @forelse($leads as $lead)
                        @php($modalUrl = route('admin.leads.show', ['lead' => $lead, 'modal' => 1, 'back' => request()->fullUrl()]))
                        <tr class="lead-row" data-lead-open="{{ $modalUrl }}">
                            <td class="lead-check"><input type="checkbox" name="ids[]" value="{{ $lead->id }}" form="lead-bulk" aria-label="Select {{ $lead->name }}" data-lead-select></td>
                            <td><a class="lead-cell" href="{{ route('admin.leads.show', $lead) }}" data-lead-open="{{ $modalUrl }}"><span class="lead-avatar">{{ strtoupper(mb_substr($lead->name, 0, 1)) }}</span><span><strong>{{ $lead->name }}</strong><small>{{ $lead->company ?: 'Independent' }} · {{ Str::headline($lead->project_type) }}</small></span></a></td>
                            <td class="lead-snippet">{{ Str::limit(preg_replace('/\s+/u', ' ', $lead->message), 90) }}</td>
                            <td><span class="contact-cell"><strong>{{ $lead->email ?: $lead->phone }}</strong><small>{{ $lead->email && $lead->phone ? $lead->phone : '' }}</small></span></td>
                            <td>{{ $lead->assignee?->name ?: 'Unassigned' }}</td>
                            <td><span class="status status-{{ $lead->status }}">{{ $lead->status }}</span></td>
                            <td><time datetime="{{ $lead->created_at->toIso8601String() }}" title="{{ $lead->created_at->format('d M Y, H:i') }}">{{ $lead->created_at->diffForHumans() }}</time></td>
                            <td>
                                <div class="lead-row-actions">
                                    @if($isSuperAdmin)
                                        <form method="POST" action="{{ route('admin.leads.destroy', $lead) }}"
                                              onsubmit="return confirm('Permanently delete this enquiry? This cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="back" value="{{ request()->fullUrl() }}">
                                            <button class="row-action row-action-danger" type="submit" title="Delete lead" aria-label="Delete lead">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M4 7h16M10 11v6m4-6v6M6 7l1 13h10l1-13M9 7V4h6v3"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8"><div class="empty-state"><i>◎</i><strong>{{ $inSpam ? 'No spam' : 'No opportunities match' }}</strong><p>{{ $inSpam ? 'Enquiries the spam check catches will appear here.' : 'New project requests from the website will appear here.' }}</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('admin.partials.pagination', ['paginator' => $leads])
    </section>

    @if($inSpam)
        <section class="lead-spam-tools">
            @if($isSuperAdmin && $counts['spam'] > 0)
                <form method="POST" action="{{ route('admin.leads.empty-spam') }}" onsubmit="return confirm('Permanently delete all {{ $counts['spam'] }} spam enquiries? This cannot be undone.')">
                    @csrf @method('DELETE')
                    <button class="console-button console-button-danger" type="submit">Empty spam ({{ $counts['spam'] }})</button>
                </form>
            @endif

            <div class="console-card lead-blocks">
                <header><small>BLOCKED SENDERS</small><span>New enquiries from these go straight to spam.</span></header>
                @forelse($blocks as $block)
                    <div class="lead-block-row">
                        <span class="type-label">{{ $block->type === 'ip' ? 'IP' : Str::headline($block->type) }}</span>
                        <strong>{{ $block->value }}</strong>
                        <small>{{ $block->reason }} · {{ $block->created_at->diffForHumans() }}</small>
                        <form method="POST" action="{{ route('admin.lead-blocks.destroy', $block) }}">
                            @csrf @method('DELETE')
                            <button class="console-button console-button-quiet" type="submit">Unblock</button>
                        </form>
                    </div>
                @empty
                    <p class="lead-blocks-empty">No senders blocked yet. Use “Spam: block sender” on an enquiry to block one.</p>
                @endforelse
            </div>
        </section>
    @endif

    <dialog class="lead-dialog" aria-labelledby="lead-dialog-title" data-lead-dialog>
        <div data-lead-dialog-body><p class="lead-dialog-loading">Loading…</p></div>
    </dialog>
@endsection
