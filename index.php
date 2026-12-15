<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Blog Studio - Human-Style SEO Writer</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: #212121;
            color: #ececec;
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background-color: #171717;
            display: flex;
            flex-direction: column;
            border-right: 1px solid #2f2f2f;
            padding: 12px;
        }
        .new-chat-btn {
            background-color: transparent;
            color: #ececec;
            border: 1px solid #424242;
            padding: 10px 14px;
            border-radius: 8px;
            text-align: left;
            font-size: 14px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: background 0.2s;
            margin-bottom: 16px;
        }
        .new-chat-btn:hover { background-color: #2f2f2f; }
        .history-title {
            font-size: 12px;
            color: #8e8ea0;
            padding: 6px 10px;
            font-weight: 600;
        }
        .history-list {
            flex: 1;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .history-item {
            padding: 10px;
            border-radius: 8px;
            font-size: 13px;
            color: #d1d5db;
            cursor: pointer;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            transition: background 0.2s;
        }
        .history-item:hover, .history-item.active { background-color: #2f2f2f; }

        /* Main Chat Area */
        .main-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            height: 100vh;
            position: relative;
        }
        .topbar {
            padding: 14px 20px;
            font-size: 16px;
            font-weight: 600;
            color: #ececec;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #2f2f2f;
        }
        .model-badge {
            font-size: 12px;
            background: #2f2f2f;
            padding: 4px 10px;
            border-radius: 12px;
            color: #10a37f;
        }

        /* Messages Feed */
        .chat-feed {
            flex: 1;
            overflow-y: auto;
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
            gap: 24px;
            align-items: center;
        }
        .welcome-box {
            text-align: center;
            margin-top: auto;
            margin-bottom: auto;
            max-width: 580px;
        }
        .welcome-box h1 {
            font-size: 26px;
            margin-bottom: 10px;
            color: #ffffff;
        }
        .welcome-box p {
            color: #9b9b9b;
            font-size: 14px;
            line-height: 1.6;
        }

        .message-wrapper {
            width: 100%;
            max-width: 800px;
            display: flex;
            gap: 14px;
        }
        .message-wrapper.user {
            justify-content: flex-end;
        }
        .user-bubble {
            background-color: #2f2f2f;
            color: #ececec;
            padding: 12px 16px;
            border-radius: 16px;
            max-width: 75%;
            font-size: 14px;
            line-height: 1.5;
        }
        .user-bubble strong { color: #10a37f; display: block; font-size: 12px; margin-bottom: 2px; margin-top: 6px; }
        .user-bubble strong:first-child { margin-top: 0; }

        .ai-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background-color: #10a37f;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 14px;
            flex-shrink: 0;
        }
        .ai-content-wrapper {
            flex: 1;
            overflow-x: auto;
        }
        .ai-content {
            font-size: 15px;
            line-height: 1.75;
            color: #ececec;
            background: transparent;
            padding: 4px;
            border-radius: 8px;
            outline: none;
        }
        .ai-content[contenteditable="true"] {
            background: #2a2a2a;
            border: 1px solid #10a37f;
            padding: 14px;
        }
        .ai-content h1, .ai-content h2, .ai-content h3 { margin: 18px 0 8px 0; color: #fff; }
        .ai-content p { margin-bottom: 12px; }
        .ai-content ul, .ai-content ol { margin-left: 22px; margin-bottom: 12px; }
        .ai-content li { margin-bottom: 6px; }

        /* Action Buttons */
        .action-bar {
            margin-top: 12px;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .action-btn {
            background: #2f2f2f;
            color: #d1d5db;
            border: 1px solid #424242;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .action-btn:hover { background: #3f3f3f; color: #fff; }
        .action-btn.active { background: #10a37f; color: #fff; border-color: #10a37f; }

        /* Follow-up / Correction Bar inside AI message */
        .correction-box {
            display: none;
            margin-top: 12px;
            background: #2a2a2a;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #424242;
            gap: 8px;
        }
        .correction-box.show { display: flex; }
        .correction-input {
            flex: 1;
            background: #1e1e1e;
            border: 1px solid #424242;
            color: #fff;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 13px;
            outline: none;
        }
        .correction-submit {
            background: #10a37f;
            color: #fff;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        /* Bottom Composer Box */
        .composer-area {
            padding: 12px 16px 20px 16px;
            display: flex;
            justify-content: center;
            background: #212121;
        }
        .composer-box {
            width: 100%;
            max-width: 800px;
            background-color: #2f2f2f;
            border-radius: 16px;
            padding: 12px 14px;
            border: 1px solid #424242;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }
        .composer-row {
            display: flex;
            gap: 10px;
            margin-bottom: 8px;
        }
        .composer-input {
            flex: 1;
            background: #212121;
            border: 1px solid #424242;
            color: #ececec;
            padding: 9px 12px;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
        }
        .composer-input:focus { border-color: #10a37f; }
        .sample-drawer {
            display: none;
            margin-bottom: 8px;
        }
        .sample-drawer textarea {
            width: 100%;
            background: #212121;
            border: 1px solid #424242;
            color: #ececec;
            padding: 9px 12px;
            border-radius: 8px;
            font-size: 13px;
            resize: vertical;
            outline: none;
            font-family: inherit;
        }
        .composer-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }
        .footer-left {
            display: flex;
            gap: 8px;
            align-items: center;
        }
        .toggle-sample-btn, .tone-select {
            background: #212121;
            border: 1px solid #424242;
            color: #d1d5db;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12px;
            cursor: pointer;
            outline: none;
        }
        .toggle-sample-btn:hover { background: #3a3a3a; color: #fff; }
        .send-btn {
            background-color: #ffffff;
            color: #000000;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .send-btn:disabled {
            background-color: #555;
            color: #999;
            cursor: not-allowed;
        }

        /* Loading Dots */
        .typing-indicator {
            display: inline-flex;
            gap: 5px;
            padding: 10px 0;
        }
        .typing-indicator span {
            width: 8px;
            height: 8px;
            background: #10a37f;
            border-radius: 50%;
            animation: bounce 1.4s infinite ease-in-out both;
        }
        .typing-indicator span:nth-child(1) { animation-delay: -0.32s; }
        .typing-indicator span:nth-child(2) { animation-delay: -0.16s; }
        @keyframes bounce {
            0%, 80%, 100% { transform: scale(0); }
            40% { transform: scale(1); }
        }

        @media (max-width: 768px) {
            .sidebar { display: none; }
            .composer-row { flex-direction: column; }
        }
    </style>
</head>
<body>

    <!-- Left Sidebar -->
    <div class="sidebar">
        <button class="new-chat-btn" onclick="startNewChat()">
            <span>+ New Blog Post</span>
        </button>
        <div class="history-title">Recent Blogs</div>
        <div class="history-list" id="historyList"></div>
    </div>

    <!-- Main Chat Window -->
    <div class="main-container">
        <div class="topbar">
            <span>AI Blog Writer Agent (Human-Style SEO)</span>
            <span class="model-badge">Gemini 3.5 Flash Lite</span>
        </div>

        <div class="chat-feed" id="chatFeed">
            <div class="welcome-box" id="welcomeBox">
                <h1>100% Natural & Human-Style SEO Blogs</h1>
                <p>Topic aur Keywords daalein. Aap generated blog ko directly edit kar sakte hain ya AI ko correction instructions dekar refine kar sakte hain.</p>
            </div>
        </div>

        <!-- Bottom Input Bar -->
        <div class="composer-area">
            <form class="composer-box" id="blogForm">
                <div class="sample-drawer" id="sampleDrawer">
                    <textarea id="sampleInput" rows="3" placeholder="Optional: Apne purane blog ka sample text yahan paste karein taaki AI bilkul aapki tarah likhe..."></textarea>
                </div>

                <div class="composer-row">
                    <input type="text" id="ideaInput" class="composer-input" placeholder="Blog Topic / Idea (e.g., How to Start a Home Bakery in India)" required>
                    <input type="text" id="keywordsInput" class="composer-input" placeholder="Target Keywords (e.g., home bakery business, baking tips, FSSAI)" required>
                </div>

                <div class="composer-footer">
                    <div class="footer-left">
                        <button type="button" class="toggle-sample-btn" onclick="toggleSample()">+ Sample Style</button>
                        <select id="toneSelect" class="tone-select">
                            <option value="Conversational & Natural">Tone: Conversational (Human)</option>
                            <option value="Professional & Insightful">Tone: Professional</option>
                            <option value="Friendly & Storytelling">Tone: Storytelling</option>
                            <option value="Direct & Actionable">Tone: Direct & Practical</option>
                        </select>
                    </div>
                    <button type="submit" class="send-btn" id="sendBtn">Generate &#8593;</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const chatFeed = document.getElementById('chatFeed');
        const welcomeBox = document.getElementById('welcomeBox');
        const blogForm = document.getElementById('blogForm');
        const sendBtn = document.getElementById('sendBtn');
        const historyList = document.getElementById('historyList');
        let blogHistory = JSON.parse(localStorage.getItem('ai_blog_history_v2') || '[]');
        let currentHistoryIndex = -1;

        function renderHistory() {
            historyList.innerHTML = '';
            blogHistory.forEach((item, index) => {
                const div = document.createElement('div');
                div.className = 'history-item' + (index === currentHistoryIndex ? ' active' : '');
                div.textContent = item.idea;
                div.onclick = () => loadFromHistory(index);
                historyList.appendChild(div);
            });
        }

        function loadFromHistory(index) {
            currentHistoryIndex = index;
            const item = blogHistory[index];
            welcomeBox.style.display = 'none';
            chatFeed.innerHTML = '';
            appendUserMessage(item.idea, item.keywords, item.sample, item.tone);
            appendAIMessage(item.output);
            renderHistory();
        }

        function startNewChat() {
            currentHistoryIndex = -1;
            chatFeed.innerHTML = '';
            chatFeed.appendChild(welcomeBox);
            welcomeBox.style.display = 'block';
            document.getElementById('ideaInput').value = '';
            document.getElementById('keywordsInput').value = '';
            document.getElementById('sampleInput').value = '';
            renderHistory();
        }

        function toggleSample() {
            const drawer = document.getElementById('sampleDrawer');
            drawer.style.display = drawer.style.display === 'block' ? 'none' : 'block';
        }

        function escapeHTML(str) {
            return str.replace(/[&<>'"]/g, tag => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;'
            }[tag]));
        }

        function formatMarkdown(text) {
            let html = escapeHTML(text);
            html = html.replace(/^### (.*$)/gim, '<h3>$1</h3>');
            html = html.replace(/^## (.*$)/gim, '<h2>$1</h2>');
            html = html.replace(/^# (.*$)/gim, '<h1>$1</h1>');
            html = html.replace(/\*\*(.*?)\*\*/gim, '<strong>$1</strong>');
            html = html.replace(/\*(.*?)\*/gim, '<em>$1</em>');
            html = html.replace(/^\- (.*$)/gim, '<li>$1</li>');
            html = html.replace(/\n\n/g, '</p><p>');
            html = html.replace(/\n/g, '<br>');
            return '<p>' + html + '</p>';
        }

        function appendUserMessage(idea, keywords, sample, tone) {
            const wrapper = document.createElement('div');
            wrapper.className = 'message-wrapper user';
            let sampleHtml = sample ? `<strong>Sample Style:</strong> ${escapeHTML(sample.substring(0, 90))}...` : '';
            wrapper.innerHTML = `
                <div class="user-bubble">
                    <strong>Topic:</strong> ${escapeHTML(idea)}
                    <strong>Keywords:</strong> ${escapeHTML(keywords)}
                    <strong>Tone:</strong> ${escapeHTML(tone)}
                    ${sampleHtml}
                </div>
            `;
            chatFeed.appendChild(wrapper);
            chatFeed.scrollTop = chatFeed.scrollHeight;
        }

        function appendAIMessage(rawText, isError = false) {
            const wrapper = document.createElement('div');
            wrapper.className = 'message-wrapper';
            const formatted = isError ? `<span style="color:#f87171;">${escapeHTML(rawText)}</span>` : formatMarkdown(rawText);
            
            wrapper.innerHTML = `
                <div class="ai-avatar">AI</div>
                <div class="ai-content-wrapper">
                    <div class="ai-content">${formatted}</div>
                    ${!isError ? `
                    <div class="action-bar">
                        <button class="action-btn" onclick="copyFormattedHTML(this)">Copy for WordPress/Docs</button>
                        <button class="action-btn" onclick="copyPlainText(this)">Copy Plain Text</button>
                        <button class="action-btn" onclick="toggleDirectEdit(this)">Edit Directly</button>
                        <button class="action-btn" onclick="toggleCorrectionBox(this)">Ask AI to Fix / Refine</button>
                    </div>
                    <div class="correction-box">
                        <input type="text" class="correction-input" placeholder="e.g., Intro ko aur catchy banao, ya 2nd paragraph ko chhota karo...">
                        <button type="button" class="correction-submit" onclick="submitCorrection(this)">Update</button>
                    </div>
                    ` : ''}
                </div>
            `;
            wrapper.dataset.raw = rawText;
            chatFeed.appendChild(wrapper);
            chatFeed.scrollTop = chatFeed.scrollHeight;
        }

        // Copy Rich HTML (Headings, Bold, Lists preserved when pasting into WordPress, Medium, Google Docs)
        function copyFormattedHTML(btn) {
            const wrapper = btn.closest('.message-wrapper');
            const contentDiv = wrapper.querySelector('.ai-content');
            const blob = new Blob([contentDiv.innerHTML], { type: 'text/html' });
            const textBlob = new Blob([contentDiv.innerText], { type: 'text/plain' });
            const item = new ClipboardItem({ 'text/html': blob, 'text/plain': textBlob });
            navigator.clipboard.write([item]).then(() => {
                const orig = btn.textContent;
                btn.textContent = 'Copied Rich Text!';
                setTimeout(() => btn.textContent = orig, 2000);
            });
        }

        // Copy Clean Plain Text
        function copyPlainText(btn) {
            const wrapper = btn.closest('.message-wrapper');
            const contentDiv = wrapper.querySelector('.ai-content');
            navigator.clipboard.writeText(contentDiv.innerText).then(() => {
                const orig = btn.textContent;
                btn.textContent = 'Copied Text!';
                setTimeout(() => btn.textContent = orig, 2000);
            });
        }

        // Direct Inline Editing
        function toggleDirectEdit(btn) {
            const wrapper = btn.closest('.message-wrapper');
            const contentDiv = wrapper.querySelector('.ai-content');
            const isEditing = contentDiv.getAttribute('contenteditable') === 'true';

            if (!isEditing) {
                contentDiv.setAttribute('contenteditable', 'true');
                contentDiv.focus();
                btn.textContent = 'Save Changes';
                btn.classList.add('active');
            } else {
                contentDiv.setAttribute('contenteditable', 'false');
                wrapper.dataset.raw = contentDiv.innerText;
                if (currentHistoryIndex >= 0 && blogHistory[currentHistoryIndex]) {
                    blogHistory[currentHistoryIndex].output = contentDiv.innerText;
                    localStorage.setItem('ai_blog_history_v2', JSON.stringify(blogHistory));
                }
                btn.textContent = 'Edit Directly';
                btn.classList.remove('active');
            }
        }

        // Show/Hide AI Correction Prompt Box
        function toggleCorrectionBox(btn) {
            const wrapper = btn.closest('.message-wrapper');
            const box = wrapper.querySelector('.correction-box');
            box.classList.toggle('show');
            if (box.classList.contains('show')) {
                box.querySelector('.correction-input').focus();
            }
        }

        // Submit AI Correction
        async function submitCorrection(btn) {
            const wrapper = btn.closest('.message-wrapper');
            const input = wrapper.querySelector('.correction-input');
            const instruction = input.value.trim();
            const currentBlog = wrapper.querySelector('.ai-content').innerText;

            if (!instruction) return;

            btn.disabled = true;
            btn.textContent = 'Fixing...';

            // Show user correction bubble
            const userCorr = document.createElement('div');
            userCorr.className = 'message-wrapper user';
            userCorr.innerHTML = `<div class="user-bubble"><strong>Correction Request:</strong> ${escapeHTML(instruction)}</div>`;
            chatFeed.appendChild(userCorr);

            const loader = document.createElement('div');
            loader.className = 'message-wrapper';
            loader.innerHTML = `<div class="ai-avatar">AI</div><div class="ai-content-wrapper"><div class="typing-indicator"><span></span><span></span><span></span></div></div>`;
            chatFeed.appendChild(loader);
            chatFeed.scrollTop = chatFeed.scrollHeight;

            try {
                const formData = new FormData();
                formData.append('mode', 'refine');
                formData.append('existing_blog', currentBlog);
                formData.append('instruction', instruction);

                const response = await fetch('generate.php', { method: 'POST', body: formData });
                const data = await response.json();
                loader.remove();

                if (data.success) {
                    appendAIMessage(data.blog);
                    if (currentHistoryIndex >= 0 && blogHistory[currentHistoryIndex]) {
                        blogHistory[currentHistoryIndex].output = data.blog;
                        localStorage.setItem('ai_blog_history_v2', JSON.stringify(blogHistory));
                    }
                    input.value = '';
                    wrapper.querySelector('.correction-box').classList.remove('show');
                } else {
                    appendAIMessage(data.error || 'Error updating blog.', true);
                }
            } catch (err) {
                loader.remove();
                appendAIMessage('Network Error: ' + err.message, true);
            } finally {
                btn.disabled = false;
                btn.textContent = 'Update';
            }
        }

        // Main Form Submit
        blogForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const idea = document.getElementById('ideaInput').value.trim();
            const keywords = document.getElementById('keywordsInput').value.trim();
            const sample = document.getElementById('sampleInput').value.trim();
            const tone = document.getElementById('toneSelect').value;

            if (!idea || !keywords) return;

            welcomeBox.style.display = 'none';
            appendUserMessage(idea, keywords, sample, tone);

            const loader = document.createElement('div');
            loader.className = 'message-wrapper';
            loader.innerHTML = `
                <div class="ai-avatar">AI</div>
                <div class="ai-content-wrapper"><div class="typing-indicator"><span></span><span></span><span></span></div></div>
            `;
            chatFeed.appendChild(loader);
            chatFeed.scrollTop = chatFeed.scrollHeight;

            sendBtn.disabled = true;
            sendBtn.textContent = 'Writing...';

            try {
                const formData = new FormData();
                formData.append('mode', 'create');
                formData.append('idea', idea);
                formData.append('keywords', keywords);
                formData.append('sample', sample);
                formData.append('tone', tone);

                const response = await fetch('generate.php', { method: 'POST', body: formData });
                const data = await response.json();
                loader.remove();

                if (data.success) {
                    appendAIMessage(data.blog);
                    blogHistory.unshift({ idea, keywords, sample, tone, output: data.blog });
                    if (blogHistory.length > 20) blogHistory.pop();
                    currentHistoryIndex = 0;
                    localStorage.setItem('ai_blog_history_v2', JSON.stringify(blogHistory));
                    renderHistory();
                } else {
                    appendAIMessage(data.error || 'Unknown error occurred.', true);
                }
            } catch (err) {
                loader.remove();
                appendAIMessage('Network ya Server Error: ' + err.message, true);
            } finally {
                sendBtn.disabled = false;
                sendBtn.innerHTML = 'Generate &#8593;';
            }
        });

        renderHistory();
    </script>
</body>
</html>
