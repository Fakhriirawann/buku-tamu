@extends('layouts.main')

@section('content')
<style>
    /* --- PERCANTIK TAMPILAN CHATBOT --- */
    .chat-container {
        min-height: 85vh;
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); /* Latar belakang lebih dalam */
        padding: 40px 20px;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .chat-box {
        background: rgba(30, 41, 59, 0.7); /* Glassmorphism effect */
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 24px;
        width: 100%;
        max-width: 750px;
        height: 650px;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    }

    /* Header Cantik */
    .chat-header {
        background: rgba(15, 23, 42, 0.8);
        padding: 20px 25px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .bot-info { display: flex; align-items: center; gap: 15px; }
    .bot-avatar {
        width: 45px; height: 45px; background: var(--lime-accent);
        border-radius: 50%; display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem; color: var(--navy-bg); box-shadow: 0 0 15px rgba(140, 198, 63, 0.4);
    }
    .bot-status { display: flex; flex-direction: column; }
    .status-indicator { display: inline-block; width: 8px; height: 8px; background-color: #22c55e; border-radius: 50%; margin-right: 6px; box-shadow: 0 0 8px #22c55e; }

    /* Area Pesan & Scrollbar Kustom */
    .chat-messages {
        flex: 1;
        padding: 25px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 18px;
        scroll-behavior: smooth;
    }
    .chat-messages::-webkit-scrollbar { width: 6px; }
    .chat-messages::-webkit-scrollbar-track { background: rgba(255, 255, 255, 0.05); }
    .chat-messages::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.2); border-radius: 10px; }

    /* Gelembung Pesan Modern */
    .message {
        max-width: 80%;
        padding: 14px 18px;
        border-radius: 18px;
        font-size: 0.95rem;
        line-height: 1.6;
        position: relative;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        animation: fadeIn 0.3s ease-in-out;
    }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    
    .message.bot {
        align-self: flex-start;
        background: rgba(255, 255, 255, 0.08);
        color: #e2e8f0;
        border-bottom-left-radius: 4px; /* Sudut tajam di kiri bawah */
    }
    .message.user {
        align-self: flex-end;
        background: linear-gradient(135deg, var(--lime-accent), #65a30d);
        color: white;
        font-weight: 500;
        border-bottom-right-radius: 4px; /* Sudut tajam di kanan bawah */
    }

    /* Area Input Floating */
    .chat-input-area {
        padding: 20px 25px;
        background: rgba(15, 23, 42, 0.8);
        border-top: 1px solid rgba(255, 255, 255, 0.08);
    }
    .input-group-floating {
        position: relative;
        display: flex;
        align-items: center;
        background: rgba(255, 255, 255, 0.07);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 50px;
        padding: 5px;
        transition: all 0.3s ease;
    }
    .input-group-floating:focus-within { border-color: var(--lime-accent); box-shadow: 0 0 0 3px rgba(140, 198, 63, 0.2); }
    .chat-input {
        flex: 1; background: transparent; border: none; color: white;
        padding: 12px 20px; outline: none; font-size: 1rem;
    }
    .chat-input::placeholder { color: rgba(255, 255, 255, 0.5); }
    .btn-send-floating {
        background: var(--lime-accent); color: var(--navy-bg); border: none;
        width: 42px; height: 42px; border-radius: 50%; display: flex;
        align-items: center; justify-content: center; cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        margin-right: 3px;
    }
    .btn-send-floating:hover { transform: scale(1.1) rotate(15deg); background: white; }
    .btn-send-floating:disabled { background: rgba(255,255,255,0.2); cursor: not-allowed; transform: none; }

    /* Animasi Loading Ketik */
    .typing { display: flex; align-items: center; gap: 5px; height: 24px; }
    .typing-dot { width: 6px; height: 6px; background: rgba(255,255,255,0.6); border-radius: 50%; animation: typing 1.4s infinite both; }
    .typing-dot:nth-child(1) { animation-delay: 0s; }
    .typing-dot:nth-child(2) { animation-delay: 0.2s; }
    .typing-dot:nth-child(3) { animation-delay: 0.4s; }
    @keyframes typing { 0%, 80%, 100% { transform: scale(0); opacity: 0.5; } 40% { transform: scale(1); opacity: 1; } }
</style>

<div class="chat-container">
    <div class="chat-box animate__animated animate__fadeInUp">
        <div class="chat-header">
            <div class="bot-info">
                <div class="bot-avatar"><i class="bi bi-robot"></i></div>
                <div class="bot-status">
                    <h5 class="text-white mb-0 fw-bold" style="font-family: 'Outfit'">E-PASS Assistant AI</h5>
                    <h6 class="text-white-50" style="font-family: 'Outfit'">by Fakhri</h6>
                    <small class="text-white-50" style="font-size: 0.8rem;"><span class="status-indicator"></span>Online & Siap Membantu</small>
                </div>
            </div>
        </div>

        <div class="chat-messages" id="chatMessages">
            <div class="message bot">
                Halo! 👋 Selamat datang di E-PASS. <br>Saya adalah asisten virtual pintar Anda. Ada yang bisa saya bantu terkait event, tiket, atau informasi lainnya hari ini? 😊
            </div>
        </div>

        <div class="chat-input-area">
            <form id="chatForm" class="input-group-floating">
                <input type="text" id="userMessage" class="chat-input" placeholder="Tulis pesan Anda di sini..." autocomplete="off">
                <button type="submit" class="btn-send-floating" id="btnSend">
                    <i class="bi bi-send-fill fs-5"></i>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const form = document.getElementById('chatForm');
    const input = document.getElementById('userMessage');
    const messages = document.getElementById('chatMessages');
    const btnSend = document.getElementById('btnSend');

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const text = input.value.trim();
        if(!text) return;

        // 1. Tampilkan Pesan User
        appendMessage(text, 'user');
        input.value = '';
        btnSend.disabled = true; // Nonaktifkan tombol saat loading

        // 2. Tampilkan Loading
        const loadingId = appendLoading();

        // 3. Kirim ke Backend
        fetch("{{ route('chatbot.send') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ message: text })
        })
        .then(res => res.json())
        .then(data => {
            removeMessage(loadingId);
            // Tampilkan balasan bot (mendukung format HTML seperti bold/baris baru)
            appendMessage(data.reply, 'bot');
        })
        .catch(err => {
            removeMessage(loadingId);
            appendMessage("Maaf, koneksi internet terputus. Silakan coba lagi.", 'bot');
            console.error(err);
        })
        .finally(() => {
            btnSend.disabled = false; // Aktifkan tombol kembali
            input.focus();
        });
    });

    function appendMessage(text, sender) {
        const div = document.createElement('div');
        div.classList.add('message', sender);
        div.innerHTML = text; 
        messages.appendChild(div);
        scrollToBottom();
    }

    function appendLoading() {
        const id = 'loading-' + Date.now();
        const div = document.createElement('div');
        div.id = id;
        div.classList.add('message', 'bot');
        div.innerHTML = '<div class="typing"><div class="typing-dot"></div><div class="typing-dot"></div><div class="typing-dot"></div></div>';
        messages.appendChild(div);
        scrollToBottom();
        return id;
    }

    function removeMessage(id) {
        const el = document.getElementById(id);
        if(el) el.remove();
    }

    function scrollToBottom() {
        messages.scrollTop = messages.scrollHeight;
    }
</script>
@endsection