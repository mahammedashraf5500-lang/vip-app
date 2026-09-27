<form action="{{ route('admin.store') }}" method="POST">

    @csrf


    <input type="text" name="name" placeholder="Name">
     
    <input type="email" name="email" placeholder="Email">
    <input type="password" name="password" placeholder="Password">
    <input type="password" name="password_confirmation" placeholder="Confirm Password">

    <input type="number" name="age" placeholder="Age">
    <input type="text" name="gender" placeholder="Gender">
    

    <button type="submit">add</button>
</form>