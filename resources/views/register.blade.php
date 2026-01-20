@extends('template/nomenu')
@section('title', 'Register')
@section('body_class', 'register-page bg-body-secondary')
@section('content')
    <div class="register-box">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <a href="{{ url('/') }}" class="link-dark text-center link-offset-2 link-opacity-100 link-opacity-50-hover">
                    <h1 class="mb-0"><b>Admin</b>LTE</h1>
                </a>
            </div>
            <div class="card-body register-card-body">
                <p class="register-box-msg">Register a new membership</p>

                {{-- 1. เพิ่มส่วนแสดง Error --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ url('/register') }}" method="post">
                    @csrf
                    <div class="input-group mb-1">
                        <div class="form-floating">
                            <input id="registerFullName" type="text" name="name" class="form-control" placeholder="" value="{{ old('name') }}" />
                            <label for="registerFullName">Full Name</label>
                        </div>
                        <div class="input-group-text"><span class="bi bi-person"></span></div>
                    </div>
                    <div class="input-group mb-1">
                        <div class="form-floating">
                            <input id="registerEmail" type="email" name="email" class="form-control" placeholder="" value="{{ old('email') }}" />
                            <label for="registerEmail">Email</label>
                        </div>
                        <div class="input-group-text"><span class="bi bi-envelope"></span></div>
                    </div>
                    <div class="input-group mb-1">
                        <div class="form-floating">
                            <input id="registerPassword" type="password" name="password" class="form-control" placeholder="" />
                            <label for="registerPassword">Password</label>
                        </div>
                        <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
                    </div>
                    
                    {{-- 2. เพิ่มช่อง Confirm Password (จำเป็นต้องมี name="password_confirmation") --}}
                    <div class="input-group mb-1">
                        <div class="form-floating">
                            <input id="registerPasswordConfirmation" type="password" name="password_confirmation" class="form-control" placeholder="" />
                            <label for="registerPasswordConfirmation">Confirm Password</label>
                        </div>
                        <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
                    </div>

                    <div class="row">
                        <div class="col-8 d-inline-flex align-items-center">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault" />
                                <label class="form-check-label" for="flexCheckDefault">
                                    I agree to the <a href="#">terms</a>
                                </label>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">Sign Up</button> {{-- แก้คำจาก Sign In เป็น Sign Up --}}
                            </div>
                        </div>
                    </div>
                </form>
                <p class="mb-0">
                    <a href="{{ url('/login') }}" class="link-primary text-center"> I already have a membership </a>
                </p>
            </div>
        </div>
    </div>
@endsection