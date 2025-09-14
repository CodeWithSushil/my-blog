<div class="container my-3">
    <div class="row justify-content-center">
        <div class="flexbox col-12 col-md-6 col-lg-4">
            <div class="card shadow">
                <form class="card-body" method="POST" action="/register">
                    <h1 class="h4 mb-3 fw-normal text-center">Create Account</h1>
                    <div class="mb-3">
                        <input class="form-control" type="text" name="name" id="name" placeholder="Full name" required />
                    </div>
                    <div class="mb-3">
                        <input class="form-control" type="email" name="email" id="email" placeholder="Email" required/>
                    </div>
                    <div class="mb-3">
                        <input class="form-control" type="password" name="password" id="password" placeholder="Password" required />
                    </div>
                    <div class="mb-3">
                        <input class="form-control" type="password" name="cpassword" id="cpassword" placeholder="Confirm password" required />
                    </div>
                    <button class="w-100 py-2 btn btn-dark" type="submit">Create</button>
                </form>
                <p class="text-center">I have already  an Account
                    <a class="text-primary" href="/login">login ?</a>
                <p>
            </div>
        </div>
    </div>
</div>

