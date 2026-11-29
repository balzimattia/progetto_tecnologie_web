$(document).ready(function () {
    //calendario
    $('#data_di_nascita_v').datepicker({
        format: 'dd/mm/yyyy',
        autoclose: true,
        todayHighlight: true,
        language: "it",
        orientation: 'bottom'
    }).on('changeDate', function (e) {
        let d = e.date;
        let formatted = d.getFullYear() + '-' +
            ('0' + (d.getMonth() + 1)).slice(-2) + '-' +
            ('0' + d.getDate()).slice(-2);
        $('#data_di_nascita').val(formatted);
    });
})
