@php
    $inModal = $inModal ?? false;
    $isSuperAdmin = auth()->user()?->role === 'super_admin';
@endphp
<div class="lead-detail {{ $inModal ? 'lead-detail-modal' : '' }}">
    <header class="lead-detail-head">
        <div>
            <small class="section-code">OPPORTUNITY #{{ str_pad((string) $lead->id, 4, '0', STR_PAD_LEFT) }}</small>
            <h2 id="lead-dialog-title">{{ $lead->name }}</h2>
            <p>{{ $lead->company ?: 'Independent enquiry' }} · {{ __('website.contact.project_options.'.$lead->project_type, [], 'en') }} · received {{ $lead->created_at->format('d M Y, H:i') }} ({{ $lead->created_at->diffForHumans() }})</p>
        </div>
        <div class="lead-detail-head-actions">
            <span class="status status-{{ $lead->status }}">{{ $lead->status }}</span>
            @if($inModal)
                <a class="row-action" href="{{ route('admin.leads.show', $lead) }}" title="Open full page" aria-label="Open full page">↗</a>
                <button class="row-action" type="button" data-lead-dialog-close title="Close" aria-label="Close">✕</button>
            @endif
        </div>
    </header>

    @if($lead->status === 'spam' && $lead->spam_reasons)
        <div class="lead-spam-note">
            <strong>Why this was marked as spam</strong>
            <ul>@foreach($lead->spam_reasons as $reason)<li>{{ $reason }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="lead-detail-body">
        <section class="lead-detail-message">
            <small>MESSAGE</small>
            <blockquote>{{ $lead->message }}</blockquote>
            <dl class="lead-detail-facts">
                <div><dt>Budget</dt><dd>{{ $lead->budget ? __('website.contact.budget_options.'.$lead->budget, [], 'en') : 'Not specified' }}</dd></div>
                <div><dt>Language</dt><dd>{{ strtoupper($lead->locale) }}</dd></div>
                <div><dt>Interest</dt><dd>{{ $lead->interest_slug ? Str::headline($lead->interest_slug) : 'Not specified' }}</dd></div>
                <div><dt>Source</dt><dd>{{ $lead->utm_source ?: 'Direct' }}{{ $lead->utm_campaign ? ' · '.$lead->utm_campaign : '' }}</dd></div>
                <div class="lead-detail-wide"><dt>Sent from</dt><dd>{{ $lead->source_url ?: 'Unknown page' }}</dd></div>
                <div><dt>IP address</dt><dd>{{ $lead->ip_address ?: 'Not recorded' }}</dd></div>
                <div><dt>First contacted</dt><dd>{{ $lead->contacted_at?->format('d M Y, H:i') ?: 'Not yet' }}</dd></div>
            </dl>
        </section>

        <aside class="lead-detail-side">
            <div class="lead-detail-contact">
                <small>CONTACT</small>
                @if($lead->email)<a href="mailto:{{ $lead->email }}"><span>@</span><strong>{{ $lead->email }}</strong></a>@endif
                @if($lead->phone)<a href="tel:{{ preg_replace('/[^+0-9]/', '', $lead->phone) }}"><span>☎</span><strong>{{ $lead->phone }}</strong></a>@endif
                @if($lead->phone)<a href="https://wa.me/{{ preg_replace('/\D/', '', $lead->phone) }}" target="_blank" rel="noopener"><span>↗</span><strong>WhatsApp conversation</strong></a>@endif
            </div>

            <form class="console-form lead-detail-form" method="POST" action="{{ route('admin.leads.update', $lead) }}">
                @csrf @method('PUT')
                <input type="hidden" name="back" value="{{ $back }}">
                <label><span>Stage</span><select name="status">@foreach($statuses as $status)<option value="{{ $status }}" @selected(old('status', $lead->status) === $status)>{{ Str::headline($status) }}</option>@endforeach</select></label>
                <label><span>Owner</span><select name="assigned_to"><option value="">Unassigned</option>@foreach($assignees as $assignee)<option value="{{ $assignee->id }}" @selected((string) old('assigned_to', $lead->assigned_to) === (string) $assignee->id)>{{ $assignee->name }}</option>@endforeach</select></label>
                <button class="console-button console-button-primary console-button-wide" type="submit">Save changes</button>
            </form>
        </aside>
    </div>

    <footer class="lead-detail-actions">
        @if($lead->status === 'spam')
            <form method="POST" action="{{ route('admin.leads.bulk') }}">
                @csrf
                <input type="hidden" name="action" value="not_spam"><input type="hidden" name="ids[]" value="{{ $lead->id }}"><input type="hidden" name="back" value="{{ $back }}">
                <button class="console-button console-button-quiet" type="submit">Not spam, restore</button>
            </form>
        @else
            <form method="POST" action="{{ route('admin.leads.bulk') }}">
                @csrf
                <input type="hidden" name="action" value="spam_block"><input type="hidden" name="ids[]" value="{{ $lead->id }}"><input type="hidden" name="back" value="{{ $back }}">
                <button class="console-button console-button-quiet" type="submit" title="Moves this enquiry to spam and sends future messages from this email, phone and IP address straight to spam">Spam: block sender</button>
            </form>
        @endif
        @if($isSuperAdmin)
            <form method="POST" action="{{ route('admin.leads.destroy', $lead) }}" onsubmit="return confirm('Permanently delete this enquiry? This cannot be undone.')">
                @csrf @method('DELETE')
                <input type="hidden" name="back" value="{{ $back }}">
                <button class="console-button console-button-danger" type="submit">Delete</button>
            </form>
        @endif
    </footer>
</div>
