@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Create Member</div>
                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <table class="table table-bordered">
                        <div class="mb-3">
                        <label for="name" class="form-label">name</label>
                        <input class="form-control" type="text" id="name" required>
                        </div>

                        <div class="row">
                        <div class="form-group col-6">
                        <label for="selectdepartment" class="form-label">Select deparment</label>
                        <select id="selectdepartment" class="form-select">
                            <option value="" hidden>Select deparment</option>
                            @foreach ($department as $departement)
                             <option value="{{$departement->id}}">{{ $departement->name }}</option>
                            @endforeach
                        </select>
                        </div>

                        <div class="form-group col-6">
                        <label for="class" class="form-label">Select class</label>
                        <select id="class" class="form-select">
                            <option value="" hidden>Select class</option>
                            @foreach ($classes as $class)
                             <option value="{{$class->id}}">{{ $class->name }}</option>
                            @endforeach
                        </select>
                        </div>
                        </div>
                        

                        <div class="mb-3">
                        <label for="description" class="form-label">description</label>
                        <textarea class="form-control" type="text-area" id="description"></textarea>
                        </div>

                        <div class="mb-3">
                        <label for="image" class="form-label">image</label>
                        <input class="form-control form-control-sm" id="image" type="file" required>
                        </div>

                        <div class="row">
                        <div class="form-group col-6">
                        <label for="phone" class="form-label">phone</label>
                        <input class="form-control form-control-sm" id="phone" type="number" required>
                        </div>

                        <div class="form-group col-6">
                        <label for="email" class="form-label">email</label>
                        <input class="form-control form-control-sm" id="email" type="email" required>
                        </div>
                        </div>

                        <div class="mt-4 d-flex gap-2 justify-content-end">
                            
                        <a href="" class="btn btn-secondary mt-2"  type="submit">cancel</a>
                        <button class="btn btn-primary mt-2"  type="submit">submit</button>
                        </div>

                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
