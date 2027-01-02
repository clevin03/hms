@php $selected = \App\Models\Patient::find(old('patient_id', $selectedId ?? null)); @endphp

<div class="mb-3">
    <label class="form-label">Patient</label>
    <div class="input-group">
        <input type="text" id="patient-text" class="form-control" autocomplete="off"
               placeholder="Name or phone number"
               value="{{ $selected ? $selected->name.' ('.$selected->phone.')' : '' }}">
        <button type="button" id="patient-button" class="btn btn-outline-primary">Search</button>
    </div>
    <input type="hidden" name="patient_id" id="patient-id" value="{{ $selected?->id }}">
    <div id="patient-results" class="list-group mt-1"></div>
</div>

<script>
(() => {
    const text = document.getElementById('patient-text');
    const id = document.getElementById('patient-id');
    const results = document.getElementById('patient-results');

    async function search() {
        const term = text.value.trim();
        if (term.length < 2) {
            results.textContent = 'Type at least 2 characters';
            return;
        }

        const response = await fetch(`{{ route('patients.search') }}?q=${encodeURIComponent(term)}`,
            { headers: { Accept: 'application/json' } });
        if (!response.ok) {
            results.textContent = 'Search failed';
            return;
        }

        const patients = await response.json();
        results.replaceChildren(...patients.map(p => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'list-group-item list-group-item-action';
            button.textContent = `${p.name} (${p.phone})`;
            button.onclick = () => {
                text.value = button.textContent;
                id.value = p.id;
                results.replaceChildren();
            };
            return button;
        }));

        if (!patients.length) results.textContent = 'No patients found';
    }

    document.getElementById('patient-button').addEventListener('click', search);

    // Enter searches instead of submitting the form
    text.addEventListener('keydown', e => {
        if (e.key === 'Enter') { e.preventDefault(); search(); }
    });

    // editing the text clears the earlier choice
    text.addEventListener('input', () => { id.value = ''; results.replaceChildren(); });
})();
</script>