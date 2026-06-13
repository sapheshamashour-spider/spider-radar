//select option dynamic
$('#occupation').on('change', function() {


    var occupation = $(this).val();


    if (occupation) {

        $.ajax({
            url: 'https://campaign-system.shop/tasks/user/' + occupation,
            type: "GET",
            dataType: "json",
            success: function(data) {
                if (data) {
                    $('#users').empty();
                    $('#users').append('<option class="form-option" hidden>Choose ..</option>');
                    $.each(data, function(key, users) {
                        
                        $('select[name="user_id"]').append(
                            '<option class="form-option"   value="'+ users.id +'" selected>' +  users.name + '</option>'
                        );
                    });
                } else {
                    $('#users').empty();
                }
            }
        });


    } else {
        $('#users').empty();
    }


});
//select option dynamic

document.addEventListener("DOMContentLoaded", function () {
    let select = document.getElementById("users");
    console.log(select);

    var oldValue = select.getAttribute("data-old-value");



    if (oldValue) {


        select = oldValue;
}
});
