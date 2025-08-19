<div class="d-flex justify-content-around align-items-center">
    <div>
        <a href="{{ route('users.edit', $user->id) }}"><button type="button" class="btn btn-primary">Edit</button></a>
    </div>
    <div class="ml-2">
        <form action="{{ route('users.destroy', $user->id) }}" method="POST">
            @csrf
            @method('delete')
            <button type="submit" class="btn btn-danger show_confirm " id="delete">Delete</button>
        </form>
    </div>
</div>
<script type="text/javascript">
    $('.show_confirm').click(function(event) {

        var form = $(this).closest("form");
        event.preventDefault();

        swal({

                title: `Are you sure you want to delete this user?`,

                text: "If you delete this, it will be gone forever.",

                icon: "warning",

                buttons: true,

                dangerMode: true,

            })

            .then((willDelete) => {

                if (willDelete) {

                    form.submit();

                }

            });

    });
</script>
