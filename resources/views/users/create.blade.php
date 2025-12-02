@extends('layouts.master')
@section('title', 'Create New User')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <h4>New User Form</h4>
        </div>
        <form method="POST" action="{{ url('users/store') }}" class="mb-5">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="userName">Name</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="userName" placeholder="Enter user name" value="{{ old('name') }}">
                    @error('name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="userAddress">Address</label>
                    <input type="text" class="form-control @error('address') is-invalid @enderror" name="address" id="userAddress" placeholder="Enter user address" value="{{ old('address') }}">
                    @error('address')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="userEmail">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" id="userEmail" placeholder="Enter user email" value="{{ old('email') }}">
                    @error('email')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="userMobileNumber">Mobile Number</label>
                    <input type="text" class="form-control @error('mobile_number') is-invalid @enderror" maxlength="11" name="mobile_number" id="userMobileNumber" placeholder="Enter user mobile number" value="{{ old('mobile_number') }}">
                    @error('mobile_number')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="userUserType">Position</label>
                    <select class="form-control @error('user_type') is-invalid @enderror" name="user_type" id="userUserType">
                        <option value="" selected disabled>Select position</option>
                        <option value="inventory-admin" {{ old('user_type') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="inventory-staff" {{ old('user_type') == 'staff' ? 'selected' : '' }}>Staff</option>
                        <option value="inventory-checker" {{ old('user_type') == 'checker' ? 'selected' : '' }}>Checker</option>
                    </select>
                    @error('user_type')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="branch">Branch</label>
                    <select class="form-control @error('branch') is-invalid @enderror" name="branch" id="branch">
                        <option value="" selected disabled>Select position</option>
                        @foreach ($branches as $branch)
                            <option value="{{ $branch->id }}" {{ old('branch') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                        @endforeach
                    </select>
                    @error('user_type')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="userDateRegistered">Date Registered</label>
                    <input type="date" class="form-control @error('registration_date') is-invalid @enderror" name="registration_date" id="userDateRegistered" value="{{ old('registration_date', \Carbon\Carbon::now()->toDateString()) }}">
                    @error('registration_date')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <p>An email will be sent to the user's email for his/her account credentials.</p>

            <a href="{{ url('users') }}" class="btn btn-secondary mt-3">Cancel</a>
            <button type="submit" class="btn btn-primary mt-3">Save</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    
</script>
@endsection