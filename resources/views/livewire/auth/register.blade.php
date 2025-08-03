<div>



    {{-- <div class="container d-flex justify-content-center align-items-center">
            <div class="form-container w3-card-4 w3-animate-opacity">
                <h2 class="text-center w3-text-blue">Register</h2>
                <form>
                    <div class="mb-3">
                        <label for="name" class="form-label w3-text-grey">Full Name</label>
                        <input type="text" class="form-control w3-input w3-border" id="name" placeholder="John Doe">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label w3-text-grey">Email address</label>
                        <input type="email" class="form-control w3-input w3-border" id="email"
                            placeholder="you@example.com">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label w3-text-grey">Password</label>
                        <input type="password" class="form-control w3-input w3-border" id="password"
                            placeholder="••••••••">
                    </div>
                    <button type="submit" class="btn btn-primary w3-button w3-blue w-100">Sign Up</button>
                </form>
            </div>
        </div> --}}


    <div class="d-flex justify-content-center align-items-center vh-100">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header text-center">
                    <h2>Registration Details</h2>
                </div>
                <div class="card-body">
                    <form action="" class="w3-card-2 w3-padding-24 w3 w3-container">
                        <div class="mb-3 w3-card-4 p-2 w3-container w3-round-large">
                            {{-- <label for="name" class="form-label">Full Name</label> --}}
                            <input type="text" class="form-control border-0" autofocus id="name"
                                placeholder="John Doe">
                        </div>
                        <div class="mb-3 w3-card-4 p-2 w3-container w3-round-large">
                            {{-- <label for="email" class="form-label">Email address</label> --}}
                            <input type="email" class="form-control border-0" id="email"
                                placeholder="you@example.com">
                        </div>
                        <div class="mb-3 w3-card-4 p-2 w3-container w3-round-large">
                            {{-- <label for="password" class="form-label">Password</label> --}}
                            <input type="password" class="form-control border-0" id="password" placeholder="••••••••">
                        </div>
                        <button type="submit" class="btn btn-primary">Register</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
