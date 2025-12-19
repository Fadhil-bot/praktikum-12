@if($errors->any())
<div class="custom-error-box" role="alert">
    <button type="button" class="close-btn" onclick="this.parentElement.style.display='none'">✕</button>
    <h4>Terjadi Kesalahan!</h4>
    <ul>
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>

<style>
    .custom-error-box{
        background: #fde7e9;
        border: 1px solid #f1c0c4;
        color: #6b1f22;
        padding: 18px 22px;
        border-radius: 8px;
        position: relative;
        margin-bottom: 18px;
    }
    .custom-error-box h4{
        margin: 0 0 8px 0;
        font-size: 18px;
        font-weight: 700;
    }
    .custom-error-box ul{
        margin: 0;
        padding-left: 20px;
    }
    .custom-error-box li{
        margin-bottom: 6px;
    }
    .custom-error-box .close-btn{
        position: absolute;
        right: 12px;
        top: 10px;
        background: transparent;
        border: none;
        font-size: 18px;
        color: #6b1f22;
        cursor: pointer;
    }
</style>

@endif
