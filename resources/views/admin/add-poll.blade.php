@extends('admin.layout')
@section('content')
<!-- Form Start -->
<form action="/add-poll" method="POST">
    @csrf
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-7">
                <div class="bg-light rounded h-100 p-4">
                    <h6 class="mb-4">Add New Poll</h6>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control @error('question') is-invalid @enderror" id="floatingInput1" name="question">
                        <label for="floatingInput1">Question</label>
                        @error('question')
                        <div class="invalid-feedback" style="display:block; position:absolute; top:25%; left:75%;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="form-floating mb-3 col-sm-6 col-xl-6">
                            <input type="text" class="form-control @error('optionOne') is-invalid @enderror" id="floatingInput2" name="optionOne">
                            <label for="floatingInput2" class="px-4">Option 1</label>

                            @error('optionOne')
                            <div class="invalid-feedback" style="display:block; position:absolute; top:25%; left:63%;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating mb-3 col-sm-6 col-xl-6">
                            <input type="text" class="form-control @error('optionTwo') is-invalid @enderror" id="floatingInput3" name="optionTwo">
                            <label for="floatingInput3" class="px-4">Option 2</label>
                            @error('optionTwo')
                            <div class="invalid-feedback" style="display:block; position:absolute; top:25%; left:63%;">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                    <div class="row">
                        <div class="form-floating mb-3 col-sm-6 col-xl-6">
                            <input type="text" class="form-control @error('optionThree') is-invalid @enderror" id="floatingInput4" name="optionThree">
                            <label for="floatingInput4" class="px-4">Option 3</label>
                        </div>
                        <div class="form-floating mb-3 col-sm-6 col-xl-6">
                            <input type="text" class="form-control @error('optionFour') is-invalid @enderror" id="floatingInput5" name="optionFour">
                            <label for="floatingInput5" class="px-4">Option 4</label>
                        </div>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="date" class="form-control" id="floatingInput6" name="expireDate">
                        <label for="floatingInput6">Expire Date</label>
                        @error('expireDate')
                        <div class="invalid-feedback" style="display:block; position:absolute; top:35%; left:75%;">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-floating mb-3">
                        <button class="btn btn-success">Add</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
<!-- Form End -->
@endsection