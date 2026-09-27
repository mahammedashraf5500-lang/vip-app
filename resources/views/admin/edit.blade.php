<form action="{{ route('admin.update') }}" method="POST">
    @csrf
    @method("put")
    <input type="text" name="name" placeholder="Name">
    <input type="email" name="email" placeholder="Email">
    
    <button type="submit">edit</button>
</form>