<div class="mx-auto max-w-2xl space-y-6">
    <div><h1 class="text-2xl font-bold">{{ isset($deal) ? 'Edit Deal' : 'Add Deal' }}</h1></div>
    <div class="card p-6">
        <form method="POST" action="{{ isset($deal) ? route('deals.update', $deal) : route('deals.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf @if(isset($deal)) @method('PUT') @endif
            <div><label class="mb-1 block text-sm font-medium">Deal Name</label><input name="name" value="{{ old('name', $deal->name ?? '') }}" required class="input"></div>
            <div><label class="mb-1 block text-sm font-medium">Client</label>
                <select name="client_id" class="input">
                    <option value="">— Select client —</option>
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}" @selected(old('client_id', $deal->client_id ?? '') == $client->id)>{{ $client->fullName() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <div><label class="mb-1 block text-sm font-medium">Value</label><input type="number" step="0.01" min="0" name="value" value="{{ old('value', $deal->value ?? '') }}" required class="input"></div>
                <div><label class="mb-1 block text-sm font-medium">Status</label>
                    <select name="status" class="input">
                        @foreach (\App\Enums\DealStatus::cases() as $status)
                            <option value="{{ $status->value }}" @selected(old('status', isset($deal) ? $deal->status->value : 'Negotiation') === $status->value)>{{ $status->value }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">Contracts & Documents</label>
                <input type="file" name="contracts[]" multiple accept=".pdf,.jpg,.jpeg,.png,.gif,.webp,.doc,.docx" class="input">
                <p class="mt-1 text-xs text-muted-foreground">PDF, images, or Word documents — max 10 MB each</p>
            </div>
            @if (isset($deal) && $deal->contracts->isNotEmpty())
                <div class="rounded-md border border-border p-3">
                    <p class="mb-2 text-sm font-medium">Existing files</p>
                    <ul class="space-y-2">
                        @foreach ($deal->contracts as $contract)
                            <li class="flex items-center justify-between text-sm">
                                <span class="flex items-center gap-2">
                                    @include('partials.icon', ['name' => 'paperclip', 'class' => 'h-3.5 w-3.5 text-muted-foreground'])
                                    {{ $contract->original_name }}
                                    <span class="text-xs text-muted-foreground">({{ $contract->formattedSize() }})</span>
                                </span>
                                <a href="{{ route('deals.contracts.download', [$deal, $contract]) }}" class="text-xs text-primary hover:underline">Download</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="flex gap-3">
                <button type="submit" class="btn btn-primary">{{ isset($deal) ? 'Update' : 'Create' }} Deal</button>
                <a href="{{ route('deals.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
