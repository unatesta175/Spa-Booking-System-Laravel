<x-admin.layout title="Edit Profile" value="{{ $user->name }}">
    <!-- Main content -->

    <x-form.container name="Edit Profile Details">
        <form action="/{{ $path }}/profile/edit" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}" required>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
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
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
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

