<script>
    export function verifyConstantly(){
        const verification= localStorage.getItem('usuario');
        if(verification){
            return false;
        }else {
            window.location.href('/login');
        }
    }
</script>