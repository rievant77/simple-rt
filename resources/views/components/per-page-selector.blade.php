<div class="flex items-center space-x-2 text-sm text-gray-600">
    <label for="per_page" class="whitespace-nowrap">Tampilkan</label>
    <select id="per_page" name="per_page" onchange="updatePerPage(this.value)"
        class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
        <option value="10" {{ request('per_page', 15) == 10 ? 'selected' : '' }}>10</option>
        <option value="15" {{ request('per_page', 15) == 15 ? 'selected' : '' }}>15</option>
        <option value="25" {{ request('per_page', 15) == 25 ? 'selected' : '' }}>25</option>
        <option value="50" {{ request('per_page', 15) == 50 ? 'selected' : '' }}>50</option>
        <option value="100" {{ request('per_page', 15) == 100 ? 'selected' : '' }}>100</option>
    </select>
    <span class="whitespace-nowrap">data</span>
</div>

<script>
    function updatePerPage(value) {
        const url = new URL(window.location.href);
        url.searchParams.set('per_page', value);
        url.searchParams.set('page', 1); // Reset to first page
        window.location.href = url.toString();
    }
</script>
