<x-public.auth-layout title="Reset Password">
    <!-- Card Content -->
    <div class="col mx-auto">
        <div class="auth-form-box">
            <div class="text-center mb-7"><a class="d-flex flex-center text-decoration-none mb-4" href="/">
                    <div class="d-flex align-items-center fw-bolder fs-3 d-inline-block">
                        <img src="{{ asset('assets/img/KSB/big-logo.png') }}" alt="phoenix" width="170" />
                    </div>
                </a>


                @if (session()->has('reset-success'))

                    <h3 class="text-body-highlight">Password Changed</h3>
                    <p class="text-body-tertiary">You can now sign in with your new password</p>
                    <a class="text-body-quaternary" href="/">Back to Home Page</a>

                @else
                    @if ($user)

                        <h3 class="text-body-highlight">Reset Your Password</h3>
                        <p class="text-body-tertiary">Reset password for <b>{{ $user->email }}</b></p>

                        <form action="/reset-password/{{ $user->reset_token }}" method="post">
                            @csrf

                            <div class="mb-3 text-start">
                                <label class="form-label" for="email">Password</label>
                                <div class="form-icon-container">
                                    <input class="form-control form-icon-input" type="password" name="password"
                                        placeholder="Insert your new password" required />
                                    <span class="fas fa-user text-body fs-9 form-icon"></span>

                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 mb-3"
                                type="submit"><i></i>Submit</button>
                        </form>

                    @else

                        <h3 class="text-body-highlight"> The link to reset your password is no longer valid.</h3>
                        <p class="text-body-tertiary">Please send another request.</p>
                        <a class="text-body-quaternary" href="/">Back to Home Page</a>
                        
                    @endif
                @endif


            </div>
        </div>





</x-public.auth-layout>
