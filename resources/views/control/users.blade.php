@extends('layouts.admin')

@section('title', 'User Management')

@section('content')
<div class="w-full">
    <div class="w-full h-full p-4 bg-white rounded-lg shadow-md">
        <h1 class="!text-xl !font-bold mb-3">Gestión de Usuarios</h1>

        <div class="w-full">
            <div class="w-full flex justify-between items-center mb-3">
                <form action="{{ route('admin.users.index') }}" method="GET" class="w-full flex gap-3 relative" id="user-search-form">   
                    <input
                        type="search"
                        name="search"
                        id="user-search"
                        class="block w-[250px] px-3 py-2.5 border border-default-medium text-sm rounded-lg shadow-xs"
                        placeholder="Search"
                        value="{{ request('search') }}"
                    />

                    <button type="submit" class="px-3 py-2.5 !rounded-lg text-black bg-[var(--verde)] hover:bg-[var(--negro)] hover:!text-[var(--beige)] transition duration-300">
                        Search
                    </button>
                </form>
                
                <a href="{{ route('admin.users.create') }}" 
                    class="flex items-center gap-1.5 px-3 py-2.5 rounded-lg bg-[var(--verde)] hover:bg-black hover:text-[var(--beige)] text-black text-sm transition duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 hover:text-[var(--beige)]">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />
                    </svg>
                </a>
            </div>

            <div id="users-table">
                @include('control.partials.users-table', ['users' => $users])
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('user-search');
    const usersTable = document.getElementById('users-table');
    const searchForm = document.getElementById('user-search-form');

    let timeout = null;

    function fetchUsers(url = null) {
        const search = searchInput.value;

        if (!url) {
            url = `{{ route('admin.users.index') }}?search=${encodeURIComponent(search)}`;
        }

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html'
            }
        })
        .then(response => response.text())
        .then(html => {
            usersTable.innerHTML = html;
        })
        .catch(error => {
            console.error('Error buscando usuarios:', error);
        });
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(timeout);

        timeout = setTimeout(() => {
            fetchUsers();
        }, 300);
    });

    searchForm.addEventListener('submit', function (event) {
        event.preventDefault();
        fetchUsers();
    });

    document.addEventListener('click', function (event) {
        const link = event.target.closest('#users-table .pagination a');

        if (link) {
            event.preventDefault();
            fetchUsers(link.href);
        }
    });
});
</script>
@endsection