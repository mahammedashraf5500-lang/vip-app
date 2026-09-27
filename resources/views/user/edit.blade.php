<form action="{{ route('user.update') }}" method="POST">
    @csrf
    @method()
    <input type="text" name="name" placeholder="Name">
    <input type="email" name="email" placeholder="Email">
    <button type="submit">Submit</button>
</form>