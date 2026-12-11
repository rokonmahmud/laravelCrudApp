@include('student.Header')
    
<form action="{{route('students.store')}}" method="post">
    @csrf
    <input type="text"  name="name" placeholder="Enter name"><br><br>
    <input type="email" name="email" placeholder="Enter email"><br><br>
    <input type="phone" name="phone" placeholder="Enter phone"><br><br>
    <input type="submit" value="SUBMIT">
</form>


</body>

</html>