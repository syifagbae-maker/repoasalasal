
<style>
.velora-float-wrap {
    position: fixed;
    right: 22px;
    bottom: 24px;
    z-index: 9999;
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 12px;
    font-family: 'Nunito Sans', sans-serif;
}

.velora-float-btn {
    width: 54px;
    height: 54px;
    border: none;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    text-decoration: none;
    font-size: 23px;
    cursor: pointer;
    box-shadow: 0 5px 18px rgba(0,0,0,.19);
    transition: .25s ease;
}

.velora-float-btn:hover {
    transform: translateY(-4px) scale(1.05);
}

.velora-wa { background: #25D366; }
.velora-ig {
    background: linear-gradient(45deg,#feda75,#fa7e1e,#d62976,#962fbf,#4f5bd5);
}
.velora-cs { background: #8e1748; }

.velora-float-label {
    position: absolute;
    right: 66px;
    background: white;
    color: #8e1748;
    padding: 7px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 800;
    white-space: nowrap;
    box-shadow: 0 3px 12px #00000015;
    pointer-events: none;
}

.velora-chat-box {
    display: none;
    width: 310px;
    max-width: calc(100vw - 35px);
    background: white;
    border-radius: 17px;
    overflow: hidden;
    box-shadow: 0 8px 35px #00000025;
    margin-bottom: 4px;
}

.velora-chat-box.open {
    display: block;
    animation: veloraChatIn .25s ease;
}

@keyframes veloraChatIn {
    from {opacity:0;transform:translateY(12px)}
    to {opacity:1;transform:translateY(0)}
}

.velora-chat-header {
    background: linear-gradient(120deg,#8e1748,#c52e7d);
    color: white;
    padding: 17px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.velora-chat-header strong {
    font-size: 14px;
}

.velora-chat-header small {
    display: block;
    font-size: 10px;
    margin-top: 4px;
    opacity: .9;
}

.velora-chat-close {
    border: none;
    background: transparent;
    color: white;
    font-size: 23px;
    cursor: pointer;
}

.velora-chat-body {
    padding: 17px;
    background: #fff7fa;
}

.velora-chat-message {
    background: white;
    border: 1px solid #f1dce6;
    padding: 12px;
    border-radius: 12px 12px 12px 3px;
    font-size: 12px;
    line-height: 1.6;
    color: #55414c;
    margin-bottom: 14px;
}

.velora-chat-input {
    width: 100%;
    border: 1px solid #ead3df;
    border-radius: 10px;
    padding: 12px;
    outline: none;
    font-size: 12px;
    font-family: inherit;
    background: white;
}

.velora-chat-input:focus {
    border-color: #c52e7d;
}

.velora-chat-send {
    width: 100%;
    border: none;
    background: #8e1748;
    color: white;
    border-radius: 10px;
    padding: 12px;
    margin-top: 9px;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
}

.velora-chat-send:hover {
    background: #681b3b;
}

.velora-chat-footer {
    text-align: center;
    font-size: 10px;
    color: #9a8791;
    padding: 10px;
}

@media(max-width:480px) {
    .velora-float-wrap {
        right: 14px;
        bottom: 17px;
    }

    .velora-float-btn {
        width: 49px;
        height: 49px;
    }
}
</style>

<div class="velora-float-wrap">

    <!-- CHAT CUSTOMER SERVICE -->
    <div class="velora-chat-box" id="veloraChatBox">

        <div class="velora-chat-header">
            <div>
                <strong>VELORA Customer Care</strong>
                <small>Halo! Ada yang bisa kami bantu?</small>
            </div>

            <button class="velora-chat-close"
                    type="button"
                    onclick="veloraCloseChat()">
                &times;
            </button>
        </div>

        <div class="velora-chat-body">

            <div class="velora-chat-message">
                Halo, selamat datang di VELORA Beauty! 💗
                <br>
                Silakan tuliskan pertanyaan atau kendala kamu.
                Tim Customer Service kami siap membantu.
            </div>

            <form id="veloraChatForm">

                <input
                    type="text"
                    id="veloraChatInput"
                    class="velora-chat-input"
                    placeholder="Tulis pesan kamu di sini..."
                    maxlength="1000"
                    required
                >

                <button type="submit" class="velora-chat-send">
                    <i class="bi bi-whatsapp"></i>
                    Kirim ke Customer Service
                </button>

            </form>

        </div>

        <div class="velora-chat-footer">
            VELORA Beauty & Care
        </div>

    </div>

    <!-- WHATSAPP -->
    <a href="https://wa.me/6283193449181"
       target="_blank"
       rel="noopener"
       class="velora-float-btn velora-wa"
       aria-label="WhatsApp VELORA"
       title="WhatsApp VELORA">
        <i class="bi bi-whatsapp"></i>
    </a>

    <!-- INSTAGRAM -->
    <a href="https://www.instagram.com/syifa_gbe/"
       target="_blank"
       rel="noopener"
       class="velora-float-btn velora-ig"
       aria-label="Instagram VELORA"
       title="Instagram VELORA">
        <i class="bi bi-instagram"></i>
    </a>

    <!-- CHAT CS -->
    <button type="button"
            class="velora-float-btn velora-cs"
            onclick="veloraToggleChat()"
            aria-label="Chat Customer Service"
            title="Chat Customer Service">
        <i class="bi bi-chat-dots-fill"></i>
    </button>

</div>

<script>
function veloraToggleChat() {
    document.getElementById('veloraChatBox')
        .classList.toggle('open');

    if (document.getElementById('veloraChatBox').classList.contains('open')) {
        document.getElementById('veloraChatInput').focus();
    }
}

function veloraCloseChat() {
    document.getElementById('veloraChatBox')
        .classList.remove('open');
}

document.getElementById('veloraChatForm')
    .addEventListener('submit', function(e) {

        e.preventDefault();

        const input = document.getElementById('veloraChatInput');
        const message = input.value.trim();

        if (!message) return;

        const phone = '6283193449181';

        const text = encodeURIComponent(
            'Halo Customer Service VELORA! 💗\n\n' +
            message +
            '\n\nSaya menghubungi melalui website VELORA.'
        );

        window.open(
            'https://wa.me/' + phone + '?text=' + text,
            '_blank',
            'noopener'
        );

        input.value = '';
    });
</script>
