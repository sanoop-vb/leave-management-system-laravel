<div class="d-flex justify-content-sm-start ">
    <div>
        <a href="{{ route('roles.edit', $role->id) }}"><button type="button" class="btn btn-primary">Edit</button></a>
    </div>
    <div class="ml-2">
        <form action="{{ route('roles.destroy', $role->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger show_confirm">Delete</button>
        </form>
    </div>
</div>
<script type="text/javascript">
    $('.show_confirm').click(function(event) {

        var form = $(this).closest("form");



        event.preventDefault();

        swal({

                title: `Are you sure you want to delete this record?`,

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
