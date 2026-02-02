<p>
    {!! DNS1D::getBarcodeSVG("$data->serial", 'C128',1.3,50); !!}

</p>
<script>
    window.print();
    window.onafterprint = function(){
        history.back();
}
</script>
