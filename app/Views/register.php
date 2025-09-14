<div class="container my-3">
    <div class="row justify-content-center">
        <div class="flexbox col-12 col-md-6 col-lg-4">
            <main class="form-signin w-100 m-auto">
                <form class="card-body" method="POST" action="/register">
<?= csrf_field() ?>
                    <h1 class="h3 mb-3 fw-normal">Create Account</h1>
                    <div class="form-floating mb-2">
                        <input class="form-control" type="text" name="name" id="name" placeholder="Full name" required />
                        <label for="name">Full name</label>
                    </div>
                    <div class="form-floating mb-2">
                        <input class="form-control" type="email" name="email" id="email" placeholder="Email" required/>
                        <label for="email">Email address</label>
                    </div>
                    <div class="form-floating mb-2">
                        <input class="form-control" type="password" name="password" id="password" placeholder="Password" required />
                        <label for="password">Password </label>
                    </div>
                    <div class="form-floating mb-2">
                        <input class="form-control" type="password" name="cpassword" id="cpassword" placeholder="Confirm password" required />
                        <label for="cpassword">Confirm password</label>
                    </div>
                    <div>
                        <input type="hidden" name="csrf_token" value="@csrf_token">
                    </div>
                    <button class="w-100 py-2 btn btn-dark" type="submit" name="register">Create</button>
                </form>
                <p class="mt-3 text-center">I have already  an Account
                    <a class="text-primary" href="/login">login ?</a>
                <p>
            </main>
        </div>
    </div>
</div>

