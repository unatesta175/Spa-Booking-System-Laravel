
                            <x-public.auth-layout title="Register">

                              <div class="col mx-auto">
                                    <div class="auth-form-box">
                                        <div class="text-center mb-7"><a
                                                class="d-flex flex-center text-decoration-none mb-4"
                                                href="/">
                                                <div class="d-flex align-items-center fw-bolder fs-3 d-inline-block">
                                                    <img src="{{ asset('assets/img/KSB/big-logo.png') }}" alt="phoenix"
                                                        width="170" /></div>
                                                    </a>
                                            <h3 class="text-body-highlight">Sign Up</h3>
                                            <p class="text-body-tertiary">Create your account today</p>
                                        </div>
                                        <form action="/register" method="post" id="register-form">
                                            @csrf
                                            <div class="mb-3 text-start">
                                                <label class="form-label" for="name">Name</label>
                                                <input class="form-control" id="name" name="name" type="text" placeholder="Name" required />
                                            </div>

                                            <div class="mb-3 text-start">
                                                <label class="form-label" for="email">Email address</label>
                                                <input class="form-control" id="email" name="email" type="email" placeholder="name@example.com" required />
                                                <p id="email-error" class="text-danger text-sm m-0 p-0 mb-2 d-none"></p>
                                            </div>

                                            <div class="mb-3 text-start">
                                                <label class="form-label" for="phone">Phone Number</label>
                                                <input class="form-control" id="phone" name="phone" type="tel" placeholder="011-11048723" required />
                                            </div>

                                            <div class="row g-3 mb-3">
                                                <div class="col-xl-6">
                                                    <label class="form-label" for="password">Password</label>
                                                    <input class="form-control form-icon-input" id="password" name="password" type="password" placeholder="Password" required />
                                                </div>
                                                <div class="col-xl-6">
                                                    <label class="form-label" for="confirmPassword">Confirm Password</label>
                                                    <input class="form-control form-icon-input" id="confirmPassword" name="password_confirmation" type="password" placeholder="Confirm Password" required />
                                                    <p id="password-error" class="text-danger text-sm m-0 p-0 mb-2 d-none"></p>
                                                </div>
                                            </div>

                                            <button class="btn btn-primary w-100 mb-3" type="submit">Sign up</button>
                                            <div class="text-center">
                                                <a class="fs-9 fw-bold" href="/login">Sign in to an existing account</a>
                                            </div>
                                        </form>


                                    </div>
                                </div>

                            </x-public.auth-layout>
