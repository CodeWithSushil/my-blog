<div class="container my-3">
    <div class="row justify-content-center">
        <div class="col-12 col-md-6 col-lg-4">
            <main class="form-signin w-100 m-auto">
                <form method="POST" action="/login">
                    <h1 class="h3 mb-3 fw-normal">Please sign in</h1>
                    <div class="form-floating mb-2">
                        <input type="email" class="form-control" name="email" id="floatingInput" placeholder="name@example.com"  required />
                        <label for="floatingInput">Email address</label>
                    </div>
                    <div class="form-floating">
                        <input type="password" class="form-control" name="password" id="floatingPassword" placeholder="Password" required />
                        <label for="floatingPassword">Password</label>
                    </div>
                    <div class="form-check text-start my-3">
                        <input class="form-check-input" type="checkbox" name="remember-me" value="remember-me" id="checkDefault" checked />
                        <label class="form-check-label" for="checkDefault"> Remember me</label>
                        <a class="form-link text-end" href="/forget-password">Forget password ?</a>
                    </div>
                    <button class="btn btn-dark w-100 py-2" type="submit" name="login">Sign in </button>
                    <p class="mt-3 text-center">I have no account
                        <a class="form-link" href="/register">create ?</a>
                    </p>
                </form>
            </main>
        </div>
    </div>
</div>
