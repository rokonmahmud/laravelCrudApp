@include('student.Header')
    
<form action="{{route('students.update', $student)}}" method="post">
    @csrf
    @method('PATCH')
    <input type="text" value="{{$student->name}}" name="name" placeholder="Enter name"><br><br>
    <input type="email" value="{{$student->email}}" name="email" placeholder="Enter email"><br><br>
    <input type="phone" value="{{$student->phone}}" name="phone" placeholder="Enter phone"><br><br>
    <input type="submit" value="UPDATE">
</form>


</body>

</html>