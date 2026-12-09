@extends('layouts.app') {{-- Sesuaikan nama main layout pembungkus dashboard Anda --}}

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');
    
    #chat-panel-scope, #chat-panel-scope * {
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
    }
    /* Custom thin scrollbar inside conversation window */
    #chatMessages::-webkit-scrollbar {
        width: 6px;
    }
    #chatMessages::-webkit-scrollbar-track {
        background: transparent;
    }
    #chatMessages::-webkit-scrollbar-thumb {
        background-color: #cbd5e1;
        border-radius: 20px;
    }
</style>

<main id="chat-panel-scope" class="flex-1 p-4 md:p-6 bg-[#f8fafc] overflow-y-auto">
    <div class="mx-auto max-w-4xl h-full flex flex-col">
        <div class="bg-white rounded-[2rem] border border-emerald-100/30 shadow-sm overflow-hidden flex flex-col h-[78vh]">
            
            <div class="flex flex-col gap-4 px-5 py-4 border-b border-slate-100 md:flex-row md:items-center md:justify-between md:px-6 md:py-4 bg-white z-10">
                <div class="flex items-center gap-3">
                    
                    
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-600 to-teal-600 font-bold text-sm text-white shadow-sm">
                            {{ strtoupper(substr($info_lawan->nama_lengkap, 0, 1)) }}
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-800 leading-none mb-1 flex items-center gap-1.5">
                                {{ $info_lawan->nama_lengkap }}
                            </h3>
                            <p class="text-xs text-slate-400 font-medium">{{ $info_lawan->role }} • Mitra Transaksi</p>
                        </div>
                    </div>
                </div>
                
                <div class="self-start md:self-auto inline-flex items-center gap-1.5 rounded-xl bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700 border border-emerald-100/50">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    Terhubung
                </div>
            </div>

            <div id="chatMessages" class="flex-1 overflow-y-auto px-5 py-6 space-y-4 bg-slate-50/60">
                @if($chat_rows->isEmpty())
                    <div class="empty-placeholder flex h-full flex-col items-center justify-center p-8 text-center text-slate-400">
                        <div class="w-12 h-12 bg-white border border-slate-100 text-slate-300 rounded-xl flex items-center justify-center mb-3 shadow-xs">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path></svg>
                        </div>
                        <p class="text-xs font-semibold text-slate-500">Belum ada obrolan</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">Kirim pesan di bawah untuk memulai negosiasi.</p>
                    </div>
                @else
                    @foreach($chat_rows as $c)
                        @php $is_me = ($c->pengirim_id == $user_id); @endphp
                        <div class="flex w-full {{ $is_me ? 'justify-end' : 'justify-start' }} animate-fade-in">
                            <div class="max-w-[75%] px-4 py-3 shadow-2xs {{ $is_me ? 'bg-emerald-600 text-white rounded-2xl rounded-tr-xs' : 'bg-white text-slate-800 rounded-2xl rounded-tl-xs border border-slate-200/60' }}">
                                <div class="whitespace-pre-wrap break-words text-sm leading-relaxed font-medium">{{ $c->pesan }}</div>
                                <div class="mt-1.5 text-right text-[10px] tracking-wide {{ $is_me ? 'text-emerald-100' : 'text-slate-400' }} font-medium">
                                    {{ date('H:i', strtotime($c->created_at)) }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

            <div class="border-t border-slate-100 bg-white px-4 py-4 md:px-5">
                <form id="chatForm" class="flex items-center gap-3">
                    <input type="text" name="pesan" placeholder="Tulis penawaran atau pesan di sini..." autocomplete="off" required
                           class="flex-1 rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3 text-sm text-slate-800 outline-none transition duration-200 focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10" />
                    
                    <button type="submit" class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-md shadow-emerald-600/10 hover:bg-emerald-700 active:scale-95 transition-all duration-150 shrink-0">
                        <svg class="w-4 h-4 transform rotate-45 translate-x-[-1px] translate-y-[1px]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</main>

<script>
    const chatMessages = document.getElementById('chatMessages');
    const chatForm = document.getElementById('chatForm');
    const chatInput = document.querySelector('input[name="pesan"]');
    
    // Sinkronisasi Endpoint Menggunakan Helper Route Laravel
    const fetchApiUrl = "{{ route('chat.api.fetch') }}?id={{ $lawan_id }}";
    const sendApiUrl = "{{ route('chat.api.send') }}";
    
    let lastMessageId = {{ $last_message_id }};

    function scrollToBottom() {
        if (!chatMessages) return;
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    function createChatElement(message) {
        const outer = document.createElement('div');
        const isMe = message.pengirim_id === {{ $user_id }};
        outer.className = `flex w-full ${isMe ? 'justify-end' : 'justify-start'}`;

        const inner = document.createElement('div');
        inner.className = 'max-w-[75%] px-4 py-3 shadow-2xs text-sm font-medium';
        inner.classList.add(...(isMe 
            ? ['bg-emerald-600', 'text-white', 'rounded-2xl', 'rounded-tr-xs'] 
            : ['bg-white', 'text-slate-800', 'rounded-2xl', 'rounded-tl-xs', 'border', 'border-slate-200/60']
        ));

        const text = document.createElement('div');
        text.className = 'whitespace-pre-wrap break-words leading-relaxed';
        text.textContent = message.pesan;
        inner.appendChild(text);

        const time = document.createElement('div');
        time.className = `mt-1.5 text-[10px] tracking-wide ${isMe ? 'text-emerald-100' : 'text-slate-400'} text-right font-medium`;
        
        // Memastikan parsing waktu tepat di browser
        const createdAt = new Date(message.created_at);
        time.textContent = createdAt.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', hour12: false });
        inner.appendChild(time);

        outer.appendChild(inner);
        return outer;
    }

    async function fetchNewMessages() {
        if (!chatMessages) return;

        try {
            const response = await fetch(`${fetchApiUrl}&since_id=${lastMessageId}`, {
                cache: 'no-store'
            });
            if (!response.ok) return;
            const data = await response.json();
            if (!data.messages || !data.messages.length) return;

            removeEmptyPlaceholder();

            for (const message of data.messages) {
                chatMessages.appendChild(createChatElement(message));
                lastMessageId = Math.max(lastMessageId, message.id);
            }

            scrollToBottom();
        } catch (error) {
            console.error('Live chat fetch error:', error);
        }
    }

    function removeEmptyPlaceholder() {
        const placeholder = chatMessages.querySelector('.empty-placeholder');
        if (placeholder) placeholder.remove();
    }

    async function sendMessage(pesan) {
        try {
            // 🛠️ PERBAIKAN: Mengirimkan data dalam bentuk JSON agar dibaca sempurna oleh Laravel
            const response = await fetch(sendApiUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ 
                    id: '{{ $lawan_id }}', 
                    pesan: pesan 
                })
            });

            if (!response.ok) {
                const text = await response.text();
                console.error('Gagal mengirim pesan:', text);
                return null;
            }

            return await response.json();
        } catch (error) {
            console.error('Live chat send error:', error);
            return null;
        }
    }

    if (chatForm) {
        chatForm.addEventListener('submit', async function (event) {
            event.preventDefault();
            const pesan = chatInput.value.trim();
            if (!pesan) return;

            chatInput.disabled = true;
            const result = await sendMessage(pesan);
            chatInput.disabled = false;

            removeEmptyPlaceholder();

            if (result && result.success && result.message) {
                chatMessages.appendChild(createChatElement(result.message));
                lastMessageId = Math.max(lastMessageId, result.message.id);
            } else {
                // Fallback lokal jika ada masalah jaringan ringan
                const fallbackMessage = {
                    id: lastMessageId + 1,
                    pengirim_id: {{ $user_id }},
                    penerima_id: {{ $lawan_id }},
                    pesan,
                    created_at: new Date().toISOString(),
                    is_read: 0,
                };
                chatMessages.appendChild(createChatElement(fallbackMessage));
                lastMessageId = Math.max(lastMessageId, fallbackMessage.id);
            }

            chatInput.value = '';
            chatInput.focus();
            scrollToBottom();
        });
    }

    window.addEventListener('load', function() {
        scrollToBottom();
        setInterval(fetchNewMessages, 3000); // Sinkronisasi otomatis setiap 3 detik
    });
</script>
@endsection