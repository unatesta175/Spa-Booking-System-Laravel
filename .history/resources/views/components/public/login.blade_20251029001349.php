<x-public.auth-layout title="Login">
    <div class="col mx-auto">
        <div class="auth-form-box">
            <div class="text-center mb-7"><a class="d-flex flex-center text-decoration-none mb-4" href="/">
                    <div class="d-flex align-items-center fw-bolder fs-3 d-inline-block">
                        <img src="{{ asset('assets/img/KSB/big-logo.png') }}" alt="phoenix" width="170" />
                    </div>
                </a>
                <h3 class="text-body-highlight">Sign In</h3>
                <p class="text-body-tertiary">Get access to your account</p>
            </div><a href="login/google"class="btn btn-phoenix-secondary w-100 mb-3"><span
                    class="fab fa-google text-danger me-2 fs-9"></span>Sign in with
                google</a>
            <div class="position-relative">
                <hr class="bg-body-secondary mt-5 mb-4" />
                <div class="divider-content-center bg-body-emphasis">or use email</div>
            </div>
            <form action="/login" method="post" needs-validation" novalidate="">
                @csrf

                <div class="mb-3 text-start">
                    <label class="form-label" for="email">Email address</label>
                    <div class="form-icon-container">
                        <input class="form-control form-icon-input" id="email" name="email" type="email"
                            placeholder="name@example.com" required />
                        <span class="fas fa-user text-body fs-9 form-icon"></span>

                    </div>
                </div>


                <div class="mb-3 text-start">
                    <label class="form-label" for="password">Password</label>
                    <div class="form-icon-container">
                        <input class="form-control form-icon-input" id="password" name="password" type="password"
                            placeholder="Password" required />
                        <span class="fas fa-key text-body fs-9 form-icon"></span>
                    </div>
                </div>

                @error('email')
                    <p class="text-danger fs-9">{{ $message }}</p>
                @enderror


                <div class="row flex-between-center mb-7">
                    <div class="col-auto">
                        <div class="form-check mb-0">
                            <input class="form-check-input" id="remember" name="remember" type="checkbox" />
                            <label class="form-check-label mb-0" for="remember">Remember
                                me</label>
                        </div>
                    </div>
                    <div class="col-auto">
                        <a class="fs-9 fw-semibold" href="/forgot-password">Forgot
                            Password</a>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 mb-3">Sign In</button>
            </form>

            <div class="text-center"><a class="fs-9 fw-bold" href="/register">Create
                    an account</a></div>

            <hr class="bg-body-secondary my-4" />

            <div class="text-center">
                <p class="text-body-tertiary mb-2 fs-9">Login as</p>
                <div class="d-flex gap-2 justify-content-center">
                    <a href="/admin" class="btn btn-sm btn-outline-primary">
                        <span class="fas fa-user-shield me-1"></span>Admin
                    </a>
                    <a href="/staff" class="btn btn-sm btn-outline-info">
                        <span class="fas fa-user-tie me-1"></span>Staff
                    </a>
                </div>
            </div>
        </div>
    </div>


</x-public.auth-layout>
