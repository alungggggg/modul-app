<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script type="text/javascript"
		src="https://app.sandbox.midtrans.com/snap/snap.js"
    data-client-key="<?= env('MIDTRANS_CLIENT_KEY') ?>"></script>
    <title>Document</title>
</head>
<body>
    <button>Berlangganan Sekarang</button>
</body>
<script>
    const urlParams = new URLSearchParams(window.location.search);
    const snapToken = urlParams.get('snap_token');

    const button = document.querySelector('button');
    button.addEventListener('click', () => {
        console.log('button clicked');
        window.snap.embed(snapToken, {
        embedId: 'snap-container'
      });
    });

    snap.pay(snapToken, {
        onSuccess: function(result){ console.log("success", result); },
        onPending: function(result){ console.log("pending", result); },
        onError: function(result){ console.log("error", result); },
        onClose: function(){ console.log("closed"); }
    });
</script>
</html>