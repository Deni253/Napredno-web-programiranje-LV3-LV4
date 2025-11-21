<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Project: {{ $project->name }}
        </h2>
    </x-slot>

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm mb-3">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Details</h5>

                        <dl class="row mb-0">
                            <dt class="col-sm-4">Description</dt>
                            <dd class="col-sm-8">{{ $project->description }}</dd>

                            <dt class="col-sm-4">Price</dt>
                            <dd class="col-sm-8">{{ $project->price }}</dd>

                            <dt class="col-sm-4">Tasks done</dt>
                            <dd class="col-sm-8">{{ $project->tasks_done }}</dd>

                            <dt class="col-sm-4">Start date</dt>
                            <dd class="col-sm-8">{{ $project->start_date }}</dd>

                            <dt class="col-sm-4">End date</dt>
                            <dd class="col-sm-8">{{ $project->end_date }}</dd>
                        </dl>
                    </div>
                </div>

                    <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h5 class="card-title mb-3">Team members</h5>

                <ul class="list-group mb-3">
                    @forelse ($project->members as $member)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>{{ $member->name }} ({{ $member->email }})</span>
                        </li>
                    @empty
                        <li class="list-group-item">No team members yet.</li>
                    @endforelse
                </ul>

                @if (auth()->id() === $project->leader_id)
                    <form method="POST"
                        action="{{ route('projects.members.add', $project) }}"
                        class="row g-2">
                        @csrf
                        <div class="col-md-8">
                            <select name="user_id" class="form-select" required>
                                <option value="">-- Choose user --</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}">
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 d-grid">
                            <button type="submit" class="btn btn-primary btn-sm">
                                Add member
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('projects.index') }}"
                       class="btn btn-outline-secondary">
                        Back to list
                    </a>
                @if (auth()->id() === $project->leader_id || $project->members->contains(auth()->id()))
                    <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-outline-primary">
                        Edit
                    </a>
                @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
