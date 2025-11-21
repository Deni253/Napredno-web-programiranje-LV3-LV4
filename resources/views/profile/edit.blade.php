<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
    <hr class="my-4">

    <h2 class="h5 mb-3">Projects where I am leader</h2>
    <ul class="list-group mb-4">
        @forelse ($ownedProjects as $project)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span>{{ $project->name }}</span>
                <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-outline-secondary">
                    Open
                </a>
            </li>
        @empty
            <li class="list-group-item">You have not created any projects yet.</li>
        @endforelse
    </ul>

    <h2 class="h5 mb-3">Projects where I am team member</h2>
    <ul class="list-group">
        @forelse ($memberProjects as $project)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span>{{ $project->name }}</span>
                <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-outline-secondary">
                    Open
                </a>
            </li>
        @empty
            <li class="list-group-item">You are not a member of any projects yet.</li>
        @endforelse
    </ul>

</x-app-layout>
