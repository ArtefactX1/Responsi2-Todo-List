<div class="p-4 space-y-4 mt-6">
    <x-nav-link-neobrutal :href="route('dashboard')" :active="request()->routeIs('dashboard')">
        Dashboard
    </x-nav-link-neobrutal>
    <x-nav-link-neobrutal :href="route('tasks.index')" :active="request()->routeIs('tasks.*')">
        My Tasks
    </x-nav-link-neobrutal>
    <x-nav-link-neobrutal :href="route('profile.edit')" :active="request()->routeIs('profile.edit')">
        Profile
    </x-nav-link-neobrutal>
</div>
