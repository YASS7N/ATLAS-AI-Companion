<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>ATLAS | Assistant</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <link rel="icon" type="image/png" href="/images/favicon.png">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
  <div id="layout" class="flex min-h-screen transition-all duration-300 ease-in-out">

    <!-- Sidebar -->
    <aside class="sidebar p-4 flex flex-col gap-6">
      <button id="newChat" class="w-full py-3 px-4 rounded-2xl text-sm font-semibold text-white"
        style="background: linear-gradient(90deg, var(--neon-blue), var(--neon-violet));
        box-shadow: 0 6px 20px rgba(56,189,248,0.12);">
        + New Chat
      </button>

      <div class="text-sm text-gray-400">Chat History</div>
      <div id="history" class="flex-1 text-sm text-gray-400 select-none">
        <div class="mt-6">No previous chats</div>
      </div>
    </aside>

    <!-- Overlay for mobile -->
    <div id="overlay" class="hidden fixed inset-0 bg-black/40 z-40"></div>

    <!-- Main -->
    <main class="main">
      <div class="header">
        <!-- Sidebar toggle -->
        <button id="toggleSidebar"
          class="mr-3 md:hidden flex items-center justify-center w-10 h-10 rounded-lg hover:bg-gray-800/50 transition">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-300" fill="none"
            viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>

        <div class="avatar-wrap">
          <img id="avatarImg" src="/images/atlas-avatar.png" alt="ATLAS Avatar"
            onerror="this.onerror=null;this.src='data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%2252%22 height=%2252%22 viewBox=%220 0 24 24%22 fill=%22%2338bdf8%22><circle cx=%2212%22 cy=%2212%22 r=%2210%22/></svg>'" />
          <div
            style="position:absolute;right:2px;bottom:2px;width:12px;height:12px;border-radius:999px;background:#20c997;border:2px solid #071024;">
          </div>
        </div>

        <div class="flex flex-col">
          <div class="flex items-center gap-2">
            <div class="text-lg font-semibold">ATLAS <span style="color:var(--neon-blue)">✦</span></div>
          </div>
          <div class="text-xs text-gray-400">Your AI Companion</div>
        </div>
      </div>

      <!-- Chat window -->
      <div id="chatWindow" class="chat-window glass">
        <div class="msg-row assistant" id="initialAssistant">
          <div style="width:56px;flex-shrink:0;">
            <img src="/images/atlas-avatar.png" alt="" class="rounded-full w-12 h-12"
              onerror="this.onerror=null;this.src='data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%2252%22 height=%2252%22 viewBox=%220 0 24 24%22 fill=%22%2338bdf8%22><circle cx=%2212%22 cy=%2212%22 r=%2210%22/></svg>'" />
          </div>
          <div>
            <div class="bubble assistant-bubble">
              Hello! I'm ATLAS, your AI companion. How can I assist you today?
            </div>
            <div class="timestamp">05:59 PM</div>
          </div>
        </div>
      </div>

      <!-- Composer -->
      <div class="composer">
        <div class="input-field">
          <svg class="w-5 h-5 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
              d="M12 19c3.866 0 7-3.134 7-7 0-3.866-3.134-7-7-7S5 8.134 5 12c0 3.866 3.134 7 7 7z" />
          </svg>
          <input id="messageInput" placeholder="Message ATLAS..." autocomplete="off" />

          <button id="micBtn" class="p-2 rounded-full" title="Voice (not active)">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" class="opacity-70">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M12 1v11"></path>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                d="M19 11a7 7 0 01-14 0"></path>
            </svg>
          </button>
        </div>

        <button id="sendBtn" class="send-btn" aria-label="Send">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
            <path d="M22 2L11 13" stroke="white" stroke-width="1.6"
              stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M22 2L15 22L11 13L2 9L22 2Z"
              fill="rgba(255,255,255,0.06)" stroke="white" stroke-width="0.8"
              stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </button>
      </div>
    </main>
  </div>

<script>
(function(){
  const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
  const chatWindow = document.getElementById('chatWindow');
  const input = document.getElementById('messageInput');
  const sendBtn = document.getElementById('sendBtn');
  const newChat = document.getElementById('newChat');
  const historyEl = document.getElementById('history');
  const toggleSidebar = document.getElementById('toggleSidebar');
  const sidebar = document.querySelector('.sidebar');
  const overlay = document.getElementById('overlay');

  let currentConversationId = null;
  let isLoading = false;
  let userMessageCount = 0;

  async function loadConversations() {
    const res = await fetch('/api/conversations');
    const data = await res.json();
    renderConversations(data);
  }

  function renderConversations(list) {
    historyEl.innerHTML = '';
    if (!list.length) {
      historyEl.innerHTML = '<div class="mt-6 text-sm text-gray-400">No previous chats</div>';
      return;
    }

    list.forEach(conv => {
      const div = document.createElement('div');
      div.className = 'flex items-center justify-between w-full hover:bg-gray-800/40 rounded px-2 py-1 group';
      if (conv.id === currentConversationId) div.classList.add('bg-gray-800/60'); // 🔹 highlight active

      const btn = document.createElement('button');
      btn.className = 'flex-1 text-left text-sm text-gray-200 truncate';
      btn.innerText = conv.title || 'Untitled Chat';
      btn.onclick = () => {
        loadConversation(conv.id);
        setActive(conv.id);
      };

      const del = document.createElement('button');
      del.className = 'opacity-0 group-hover:opacity-100 text-gray-400 hover:text-red-500 transition';
      del.innerHTML = '<i class="fa-solid fa-trash"></i>';
      del.onclick = async (e) => {
        e.stopPropagation();
        await fetch(`/api/conversations/${conv.id}`, { 
          method: 'DELETE',
          headers: { 'X-CSRF-TOKEN': csrf }
        });
        if (conv.id === currentConversationId) {
          chatWindow.innerHTML = '';
          currentConversationId = null;
        }
        loadConversations();
      };

      div.appendChild(btn);
      div.appendChild(del);
      historyEl.appendChild(div);
    });
  }

  function setActive(id) {
    currentConversationId = id;
    [...historyEl.children].forEach(div => {
      div.classList.toggle('bg-gray-800/60', div.querySelector('button')?.onclick?.toString().includes(`(${id})`));
    });
  }

  async function loadConversation(id) {
    chatWindow.innerHTML = '';
    const res = await fetch(`/api/conversations/${id}`);
    const messages = await res.json();
    messages.forEach(m => appendMessage(m.role, m.content, m.created_at));
    currentConversationId = id;
    userMessageCount = messages.filter(m => m.role === 'user').length;
    loadConversations();
  }

  function appendMessage(role, text, time = null) {
    const row = document.createElement('div');
    row.className = 'msg-row ' + (role === 'user' ? 'user' : 'assistant');
    const avatarCol = document.createElement('div');
    avatarCol.style.width = '56px';
    avatarCol.style.flexShrink = '0';

    if (role === 'user') {
      const icon = document.createElement('i');
      icon.className = 'fa-solid fa-user text-2xl user-icon';
      avatarCol.appendChild(icon);
    } else {
      const img = document.createElement('img');
      img.src = '/images/atlas-avatar.png';
      img.className = 'rounded-full w-12 h-12';
      avatarCol.appendChild(img);
    }

    const bubbleCol = document.createElement('div');
    const bubble = document.createElement('div');
    bubble.className = 'bubble ' + (role === 'user' ? 'user-bubble' : 'assistant-bubble');
    bubble.innerText = text;
    bubbleCol.appendChild(bubble);

    const ts = document.createElement('div');
    ts.className = 'timestamp';
    const d = time ? new Date(time) : new Date();
    ts.innerText = d.toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'});
    bubbleCol.appendChild(ts);

    if (role === 'user') {
      row.appendChild(bubbleCol);
      row.appendChild(avatarCol);
    } else {
      row.appendChild(avatarCol);
      row.appendChild(bubbleCol);
    }

    chatWindow.appendChild(row);
    chatWindow.scrollTo({top: chatWindow.scrollHeight, behavior:'smooth'});
  }

  async function sendMessage(prompt) {
    if (!prompt.trim() || isLoading) return;
    appendMessage('user', prompt);
    userMessageCount++;
    isLoading = true;

    try {
      const res = await fetch('/api/chat', {
        method: 'POST',
        headers: {'Content-Type':'application/json','X-CSRF-TOKEN':csrf},
        body: JSON.stringify({ prompt, conversation_id: currentConversationId })
      });

      const data = await res.json();
      const replyText = data.reply ?? data.message ?? 'Sorry, I couldn’t respond this time.';
      appendMessage('assistant', replyText);
      if (!currentConversationId) {
        currentConversationId = data.conversation_id;
      }

      if (userMessageCount === 2) {
        await fetch(`/api/conversations/${currentConversationId}`, {
          method: 'PUT',
          headers: {'Content-Type': 'application/json','X-CSRF-TOKEN': csrf},
          body: JSON.stringify({ title: prompt.substring(0, 50) })
        });
      }

      loadConversations();
      setActive(currentConversationId);
    } catch {
      appendMessage('assistant', 'Error contacting assistant.');
    } finally {
      isLoading = false;
    }
  }

  sendBtn.addEventListener('click', () => {
    const text = input.value.trim();
    if (!text) return;
    sendMessage(text);
    input.value = '';
  });

  input.addEventListener('keydown', e => {
    if (e.key === 'Enter' && !e.shiftKey) {
      e.preventDefault();
      sendBtn.click();
    }
  });

  newChat.addEventListener('click', () => {
    chatWindow.innerHTML = '';
    currentConversationId = null;
    userMessageCount = 0;
    loadConversations();
  });

  toggleSidebar?.addEventListener('click', () => {
    const isOpen = sidebar.classList.toggle('open');
    overlay.classList.toggle('hidden', !isOpen);
  });

  overlay?.addEventListener('click', () => {
    sidebar.classList.remove('open');
    overlay.classList.add('hidden');
  });

  loadConversations();
})();
</script>

</body>
</html>
