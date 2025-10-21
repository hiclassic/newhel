@extends('admin.maindesign')

@section('add_doctors')
<form action="{{ route('post_add_doctor') }}" method="POST" enctype="multipart/form-data">
    @csrf

    @if(session('doctor_addmessage'))
        <div class="alert alert-success">
            {{ session('doctor_addmessage') }}
        </div>
    @endif
    <div>
        <input type="text" name="doctors_name" placeholder="Enter Doctor Name">
    </div> <br><br>
    <div>
        <input type="text" name="doctors_phone" placeholder="Enter Doctor Phone">
    </div><br><br>
    <div>
        <input type="text" name="speciality" placeholder="Enter Doctor Specialization">
    </div><br><br>
    <div>
        <input type="text" name="room_number" placeholder="Enter Doctor's Room Number">
    </div><br><br>
    <div>
        <label style="border-radius: 12px; padding: 12px; background: #f0f0f0;" class= "bg bg-primary" for="doctor_image">Upload Doctor's Image here!</label> <br>
        <input type="file" name="doctor_image">
    </div><br><br>
    <div>
        <input type="submit" value="Add Doctor" class="btn btn-primary">
    </div><br><br>
</form>
    
@endsection