@props(['action', 'search'])

<div class="admin-filter-panel">
    <form method="GET" action="{{ $action }}" class="admin-catalog-filters">
        <div class="admin-search-bar">
            <div>
                <i data-lucide="search" aria-hidden="true"></i>
                <input type="search" name="q" maxlength="255" value="{{ request('q') }}"
                    aria-label="Search by {{ $search }}" placeholder="{{ $search }}">
            </div>
        </div>

        {{ $slot }}

        <select name="status" aria-label="Status" class="admin-filter-select">
            <option value="">All statuses</option>
            <option value="1" @selected(request('status') === '1')>Active</option>
            <option value="0" @selected(request('status') === '0')>Inactive</option>
        </select>
        <select name="featured" aria-label="Featured status" class="admin-filter-select">
            <option value="">Any featured status</option>
            <option value="1" @selected(request('featured') === '1')>Featured</option>
            <option value="0" @selected(request('featured') === '0')>Not featured</option>
        </select>

        <div class="admin-filter-actions">
            <button type="submit" class="btn btn-primary">Apply filters</button>
            <a href="{{ $action }}" class="btn btn-light">Clear</a>
        </div>
    </form>
</div>
