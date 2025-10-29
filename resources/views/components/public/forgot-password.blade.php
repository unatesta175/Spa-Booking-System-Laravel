<x-public.auth-layout title="Forget Password">

    <div class="col mx-auto">
        <div class="auth-form-box">
            <div class="text-center"><a class="d-flex flex-center text-decoration-none mb-4" href="/">
                    <div class="d-flex align-items-center fw-bolder fs-3 d-inline-block">
                        <img src="{{ asset('assets/img/KSB/big-logo.png') }}" alt="phoenix" width="170" />
                    </div>
                </a>
                <h4 class="text-body-highlight">Forgot your password?</h4>
                <p class="text-body-tertiary mb-5">Enter your email below and we will <br class="d-md-none" />send you
                    <br class="d-none d-xxl-block" />a reset link
                </p>
                <form class="d-flex align-items-center mb-5" action="/forgot-password" method="post" id="forgot-form">
                    @csrf
                    <input class="form-control flex-1" name="email" id="email" type="email" placeholder="Email" required/>
                    <p id="forgot-error" class="text-danger text-sm m-0 p-0 d-none">Emel tidak berdaftar</p>
                    <button
                        type="submit" class="btn btn-primary ms-2 d-block">Send<i ></i>
                    </button>
                </form>


                <a class="fs-9 fw-bold" href="/login">Continue login</a>
            </div>
        </div>
    </div>



</x-public.auth-layout>
