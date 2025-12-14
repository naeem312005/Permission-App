<!-- Javascript -->
    <script src="{{asset('backend/assets')}}/js/jquery.min.js"></script>
    <script src="{{asset('backend/assets')}}/js/countto.js"></script>
    <script src="{{asset('backend/assets')}}/js/bootstrap.min.js"></script>
    <script src="{{asset('backend/assets')}}/js/bootstrap-select.min.js"></script>
    <script src="{{asset('backend/assets')}}/js/apexcharts/apexcharts.js"></script>
    <script src="{{asset('backend/assets')}}/js/apexcharts/small-chart-1.js"></script>
    <script src="{{asset('backend/assets')}}/js/apexcharts/small-chart-2.js"></script>
    <script src="{{asset('backend/assets')}}/js/apexcharts/small-chart-3.js"></script>
    <script src="{{asset('backend/assets')}}/js/apexcharts/small-chart-4.js"></script>
    <script src="{{asset('backend/assets')}}/js/apexcharts/line-chart-twoline.js"></script>
    <script src="{{asset('backend/assets')}}/js/apexcharts/candlestick-1.js"></script>
    <script src="{{asset('backend/assets')}}/js/apexcharts/candlestick-4.js"></script>
    <script src="{{asset('backend/assets')}}/js/apexcharts/candlestick-5.js"></script>

     <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>

      <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>




          <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- <script src="js/switcher.js"></script> -->
    <script defer src="{{asset('backend/assets')}}/js/theme-settings.js"></script>
    <script src="{{asset('backend/assets')}}/js/main.js"></script>

    <script>
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "3000",
        };

        @if (Session::has('success'))
            toastr.success("{{ Session::get('success') }}");
        @endif
        @if (Session::has('error'))
            toastr.error("{{ Session::get('error') }}");
        @endif
        @if (Session::has('info'))
            toastr.info("{{ Session::get('info') }}");
        @endif
        @if (Session::has('warning'))
            toastr.warning("{{ Session::get('warning') }}");
        @endif
    </script>

    <script>

            $(document).on('click', '.delete-btn', function(e) {
                e.preventDefault();
                let form = $(this).closest('form');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "This item will be deleted!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, Delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });


    </script>
@stack('script')
