<div class="mx-auto max-w-2xl space-y-6">
    <div><h1 class="text-2xl font-bold">{{ isset($lead) ? 'Edit Lead' : 'Add Lead' }}</h1></div>
    <div class="card p-6">
        <form method="POST" action="{{ isset($lead) ? route('leads.update', $lead) : route('leads.store') }}" class="space-y-4">
            @csrf @if(isset($lead)) @method('PUT') @endif
            <div class="grid gap-4 md:grid-cols-2">
                <div><label class="mb-1 block text-sm font-medium">First Name</label><input name="first_name" value="{{ old('first_name', $lead->first_name ?? '') }}" required class="input"></div>
                <div><label class="mb-1 block text-sm font-medium">Last Name</label><input name="last_name" value="{{ old('last_name', $lead->last_name ?? '') }}" required class="input"></div>
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <div><label class="mb-1 block text-sm font-medium">Phone</label><input name="phone" value="{{ old('phone', $lead->phone ?? '') }}" class="input"></div>
                <div><label class="mb-1 block text-sm font-medium">Email</label><input type="email" name="email" value="{{ old('email', $lead->email ?? '') }}" class="input"></div>
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <div><label class="mb-1 block text-sm font-medium">Company</label><input name="company" value="{{ old('company', $lead->company ?? '') }}" class="input"></div>
                <div><label class="mb-1 block text-sm font-medium">Source</label><input name="source" value="{{ old('source', $lead->source ?? '') }}" class="input"></div>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">Status</label>
                <select name="status" class="input">
                    @foreach (\App\Enums\LeadStatus::cases() as $status)
                        <option value="{{ $status->value }}" @selected(old('status', isset($lead) ? $lead->status->value : 'New') === $status->value)>{{ $status->value }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="btn btn-primary">{{ isset($lead) ? 'Update' : 'Create' }} Lead</button>
                <a href="{{ route('leads.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
