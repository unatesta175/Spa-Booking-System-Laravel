<x-admin.layout title="Edit Profile" value="{{ $user->name }}">
    <!-- Main content -->

    <x-form.container name="Edit Profile Details">
        <form action="/{{ $path }}/profile/edit" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <x-form.input name="name" title="Name" type="text" value="{{ old('name', $user->name) }}" required />
                    </div>

                    <div class="col-md-6">
                        <x-form.input name="email" title="Email" type="email" value="{{ old('email', $user->email) }}" required />
                    </div>

                    <div class="col-md-6">
                        <x-form.input name="phone" title="Phone Number" type="text" value="{{ old('phone', $user->phone) }}" required />
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="role" class="form-label">Role</label>
                            <input type="text" id="role" class="form-control" value="{{ $user->role }}" disabled readonly>
                            <small class="text-muted">Role cannot be changed</small>
                        </div>
                    </div>

                    @if($user->image)
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Current Profile Picture</label>
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $user->image) }}" alt="Profile" class="rounded" style="max-width: 150px; height: auto;">
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="image" class="form-label">Profile Picture <small class="text-muted">(Optional)</small></label>
                            <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                            <small class="text-muted">Leave empty to keep current picture</small>
                            <x-form.error name="image" />
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer border-top border-dashed pt-4">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <span class="fas fa-save me-2"></span>Save Changes
                    </button>
                    <a href="/{{ $path }}/profile" class="btn btn-outline-secondary">
                        <span class="fas fa-times me-2"></span>Cancel
                    </a>
                </div>
            </div>
        </form>
    </x-form.container>

    <!-- /.content -->
</x-admin.layout>

