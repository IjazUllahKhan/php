<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SocialConnect | Full Social Network</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --fb-blue: #1877f2; --fb-bg: #f0f2f5; --fb-white: #ffffff; }
        body { background-color: var(--fb-bg); font-family: 'Segoe UI', Helvetica, Arial, sans-serif; }
        .navbar { background-color: var(--fb-white); box-shadow: 0 2px 4px rgba(0,0,0,0.1); position: sticky; top: 0; z-index: 1000; }
        .nav-link { color: #65676b; font-size: 1.5rem; margin: 0 10px; transition: 0.3s; }
        .nav-link:hover, .nav-link.active { color: var(--fb-blue); }
        .card { border: none; border-radius: 8px; box-shadow: 0 1px 2px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .post-input { background-color: #f0f2f5; border-radius: 20px; border: none; padding: 10px 20px; cursor: pointer; width: 100%; text-align: left; color: #65676b; }
        .post-input:hover { background-color: #e4e6e9; }
        .profile-pic { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; background: #ddd; }
        .post-header img { width: 40px; height: 40px; border-radius: 50%; margin-right: 10px; }
        .post-author { font-weight: 600; color: #050505; text-decoration: none; }
        .post-author:hover { text-decoration: underline; }
        .post-time { font-size: 0.8rem; color: #65676b; }
        .post-content { font-size: 0.95rem; color: #050505; padding: 10px 0; }
        .post-actions { border-top: 1px solid #e4e6e9; border-bottom: 1px solid #e4e6e9; display: flex; padding: 5px 0; }
        .action-btn { flex: 1; background: none; border: none; color: #65676b; font-weight: 600; padding: 8px; border-radius: 4px; transition: 0.2s; }
        .action-btn:hover { background-color: #f2f2f2; }
        .action-btn.active { color: var(--fb-blue); }
        
        /* Improved Comments UI */
        .comment-section { background-color: #fff; border-radius: 0 0 8px 8px; padding: 10px; }
        .comment-item { display: flex; margin-bottom: 12px; }
        .comment-bubble { background-color: #f0f2f5; border-radius: 18px; padding: 8px 12px; max-width: 90%; }
        .comment-user { font-weight: 600; font-size: 0.85rem; color: #050505; margin-bottom: 2px; }
        .comment-text { font-size: 0.9rem; color: #050505; line-height: 1.3; }
        .comment-box { display: flex; align-items: center; padding: 10px 0; border-top: 1px solid #f0f2f5; }
        .comment-input { background-color: #f0f2f5; border-radius: 20px; border: none; padding: 8px 15px; flex: 1; margin-left: 10px; font-size: 0.9rem; }
        .comment-input:focus { outline: none; background-color: #e4e6e9; }

        .sidebar-link { display: flex; align-items: center; padding: 10px; border-radius: 8px; text-decoration: none; color: #050505; font-weight: 500; transition: 0.2s; }
        .sidebar-link:hover { background-color: #e4e6e9; }
        .sidebar-link i { width: 36px; height: 36px; background-color: #e4e6e9; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 12px; color: var(--fb-blue); }
        
        #auth-container { max-width: 400px; margin: 100px auto; }
        .chat-window { position: fixed; bottom: 0; right: 80px; width: 300px; background: white; border-radius: 8px 8px 0 0; box-shadow: 0 0 10px rgba(0,0,0,0.2); display: none; z-index: 1001; }
        .chat-header { background: var(--fb-blue); color: white; padding: 10px; border-radius: 8px 8px 0 0; display: flex; justify-content: space-between; align-items: center; }
        .chat-body { height: 300px; overflow-y: auto; padding: 10px; background: #f9f9f9; }
        .message { margin-bottom: 10px; padding: 8px 12px; border-radius: 18px; max-width: 80%; font-size: 0.9rem; clear: both; }
        .message.sent { background: var(--fb-blue); color: white; float: right; border-bottom-right-radius: 4px; }
        .message.received { background: #e4e6e9; color: black; float: left; border-bottom-left-radius: 4px; }
        
        /* Friends Section */
        .friend-card { display: flex; align-items: center; justify-content: space-between; padding: 10px; border-bottom: 1px solid #f0f2f5; }
        .friend-info { display: flex; align-items: center; }
        .friend-name { font-weight: 600; margin-left: 10px; }
    </style>
</head>
<body>

<!-- Auth Section -->
<div id="auth-section">
    <div id="auth-container" class="card p-4">
        <h3 class="text-center mb-4 fw-bold text-primary">SocialConnect</h3>
        <div id="login-form">
            <input type="email" id="login-email" class="form-control mb-3" placeholder="Email address">
            <input type="password" id="login-password" class="form-control mb-3" placeholder="Password">
            <button class="btn btn-primary w-100 fw-bold py-2" onclick="login()">Log In</button>
            <hr>
            <button class="btn btn-success w-100 fw-bold py-2" onclick="toggleAuth(false)">Create New Account</button>
        </div>
        <div id="register-form" style="display: none;">
            <input type="text" id="reg-username" class="form-control mb-3" placeholder="Username">
            <input type="email" id="reg-email" class="form-control mb-3" placeholder="Email address">
            <input type="password" id="reg-password" class="form-control mb-3" placeholder="Password">
            <button class="btn btn-success w-100 fw-bold py-2" onclick="register()">Sign Up</button>
            <hr>
            <button class="btn btn-primary w-100 fw-bold py-2" onclick="toggleAuth(true)">Already have an account?</button>
        </div>
    </div>
</div>

<!-- Main App Section -->
<div id="app-section" style="display: none;">
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary fs-3" href="#" onclick="location.reload()">SocialConnect</a>
            <div class="d-flex align-items-center">
                <a href="#" class="nav-link active"><i class="fas fa-home"></i></a>
                <a href="#" class="nav-link position-relative" onclick="showNotifications()">
                    <i class="fas fa-bell"></i>
                    <span id="notif-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="display:none; font-size: 0.6rem;">0</span>
                </a>
                <a href="#" class="nav-link" onclick="showProfileModal()"><i class="fas fa-user-circle"></i></a>
                <a href="#" class="nav-link" onclick="logout()"><i class="fas fa-sign-out-alt"></i></a>
                <img src="" class="profile-pic ms-3" id="nav-profile-pic" onerror="this.src='https://via.placeholder.com/40'">
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <!-- Left Sidebar -->
            <div class="col-md-3 d-none d-md-block">
                <a href="#" class="sidebar-link mb-2" onclick="showProfileModal()">
                    <img src="" class="profile-pic me-2" id="side-profile-pic" onerror="this.src='https://via.placeholder.com/36'">
                    <span id="side-username">Username</span>
                </a>
                <a href="#" class="sidebar-link" onclick="showFriendsModal()"><i class="fas fa-user-friends"></i> Friends</a>
                <a href="#" class="sidebar-link"><i class="fas fa-users"></i> Groups</a>
                <a href="#" class="sidebar-link"><i class="fas fa-tv"></i> Watch</a>
            </div>

            <!-- Main Feed -->
            <div class="col-md-6">
                <!-- Create Post -->
                <div class="card p-3">
                    <div class="d-flex align-items-center mb-3">
                        <img src="" class="profile-pic me-2" id="post-input-pic" onerror="this.src='https://via.placeholder.com/40'">
                        <button class="post-input" data-bs-toggle="modal" data-bs-target="#postModal">What's on your mind, <span id="user-first-name">User</span>?</button>
                    </div>
                    <div class="d-flex border-top pt-2">
                        <button class="action-btn"><i class="fas fa-video text-danger me-2"></i> Live Video</button>
                        <button class="action-btn"><i class="fas fa-images text-success me-2"></i> Photo/Video</button>
                        <button class="action-btn"><i class="fas fa-smile text-warning me-2"></i> Feeling/Activity</button>
                    </div>
                </div>

                <!-- Posts Container -->
                <div id="posts-container"></div>
            </div>

            <!-- Right Sidebar -->
            <div class="col-md-3 d-none d-md-block">
                <h6 class="text-muted fw-bold mb-3">Contacts</h6>
                <div id="contacts-list"></div>
            </div>
        </div>
    </div>
</div>

<!-- Post Modal -->
<div class="modal fade" id="postModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Create Post</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <textarea id="post-content" class="form-control border-0 fs-5" rows="4" placeholder="What's on your mind?"></textarea>
            </div>
            <div class="modal-footer border-0">
                <button class="btn btn-primary w-100 fw-bold" onclick="createPost()">Post</button>
            </div>
        </div>
    </div>
</div>

<!-- Profile Modal -->
<div class="modal fade" id="profileModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Profile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <img src="" id="profile-preview" class="profile-pic" style="width:100px; height:100px;" onerror="this.src='https://via.placeholder.com/100'">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Username</label>
                    <input type="text" id="edit-username" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Bio</label>
                    <textarea id="edit-bio" class="form-control" rows="2"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Profile Picture URL</label>
                    <input type="text" id="edit-pic" class="form-control" placeholder="https://example.com/image.jpg" oninput="document.getElementById('profile-preview').src=this.value">
                </div>
            </div>
            <div class="modal-footer border-0">
                <button class="btn btn-primary w-100 fw-bold" onclick="updateProfile()">Save Changes</button>
            </div>
        </div>
    </div>
</div>

<!-- Friends Modal -->
<div class="modal fade" id="friendsModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Find Friends</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="friends-list-container" style="max-height: 400px; overflow-y: auto;">
                <!-- Friends list will be loaded here -->
            </div>
        </div>
    </div>
</div>

<!-- Chat Window -->
<div class="chat-window" id="chat-window">
    <div class="chat-header">
        <span id="chat-user-name" class="fw-bold">Chat</span>
        <button class="btn-close btn-close-white" onclick="closeChat()"></button>
    </div>
    <div class="chat-body" id="chat-messages"></div>
    <div class="p-2 border-top">
        <input type="text" id="chat-input" class="form-control rounded-pill" placeholder="Type a message..." onkeypress="if(event.key==='Enter') sendMessage()">
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    let currentUser = null;
    let activeChatUser = null;

    function toggleAuth(isLogin) {
        document.getElementById('login-form').style.display = isLogin ? 'block' : 'none';
        document.getElementById('register-form').style.display = isLogin ? 'none' : 'block';
    }

    async function login() {
        const email = document.getElementById('login-email').value;
        const password = document.getElementById('login-password').value;
        const res = await fetch('api.php?action=login', {
            method: 'POST',
            body: JSON.stringify({ email, password })
        });
        const data = await res.json();
        if (data.status === 'success') {
            currentUser = data.user;
            initApp();
        } else {
            Swal.fire('Error', data.error, 'error');
        }
    }

    async function register() {
        const username = document.getElementById('reg-username').value;
        const email = document.getElementById('reg-email').value;
        const password = document.getElementById('reg-password').value;
        const res = await fetch('api.php?action=register', {
            method: 'POST',
            body: JSON.stringify({ username, email, password })
        });
        const data = await res.json();
        if (data.status === 'success') {
            Swal.fire('Success', 'Account created! Please login.', 'success');
            toggleAuth(true);
        } else {
            Swal.fire('Error', data.error, 'error');
        }
    }

    function initApp() {
        document.getElementById('auth-section').style.display = 'none';
        document.getElementById('app-section').style.display = 'block';
        updateUIWithUser();
        fetchPosts();
        fetchNotifications();
        fetchContacts();
        setInterval(fetchNotifications, 10000);
    }

    function updateUIWithUser() {
        document.getElementById('side-username').innerText = currentUser.username;
        document.getElementById('user-first-name').innerText = currentUser.username;
        const pic = currentUser.profile_pic || 'https://via.placeholder.com/40';
        document.getElementById('nav-profile-pic').src = pic;
        document.getElementById('side-profile-pic').src = pic;
        document.getElementById('post-input-pic').src = pic;
    }

    function showProfileModal() {
        document.getElementById('edit-username').value = currentUser.username;
        document.getElementById('edit-bio').value = currentUser.bio || '';
        document.getElementById('edit-pic').value = currentUser.profile_pic || '';
        document.getElementById('profile-preview').src = currentUser.profile_pic || 'https://via.placeholder.com/100';
        new bootstrap.Modal(document.getElementById('profileModal')).show();
    }

    async function updateProfile() {
        const username = document.getElementById('edit-username').value;
        const bio = document.getElementById('edit-bio').value;
        const profile_pic = document.getElementById('edit-pic').value;
        
        const res = await fetch('api.php?action=update_profile', {
            method: 'POST',
            body: JSON.stringify({ username, bio, profile_pic })
        });
        const data = await res.json();
        if (data.status === 'success') {
            currentUser.username = username;
            currentUser.bio = bio;
            currentUser.profile_pic = profile_pic;
            updateUIWithUser();
            bootstrap.Modal.getInstance(document.getElementById('profileModal')).hide();
            Swal.fire('Success', 'Profile updated!', 'success');
            fetchPosts();
        }
    }

    async function fetchPosts() {
        const res = await fetch('api.php?action=fetch_posts');
        const posts = await res.json();
        const container = document.getElementById('posts-container');
        container.innerHTML = posts.map(post => `
            <div class="card">
                <div class="card-body">
                    <div class="post-header d-flex align-items-center mb-2">
                        <img src="${post.profile_pic || 'https://via.placeholder.com/40'}" onerror="this.src='https://via.placeholder.com/40'">
                        <div>
                            <a href="#" class="post-author">${post.username}</a>
                            <div class="post-time">${new Date(post.created_at).toLocaleString()}</div>
                        </div>
                    </div>
                    <div class="post-content">${post.content}</div>
                    <div class="post-actions">
                        <button class="action-btn ${post.is_liked ? 'active' : ''}" onclick="toggleLike(${post.id})">
                            <i class="fa${post.is_liked ? 's' : 'r'} fa-thumbs-up me-2"></i> Like (${post.likes_count})
                        </button>
                        <button class="action-btn" onclick="toggleComments(${post.id})">
                            <i class="far fa-comment me-2"></i> Comment
                        </button>
                        <button class="action-btn"><i class="far fa-share-square me-2"></i> Share</button>
                    </div>
                    <div id="comments-section-${post.id}" class="comment-section" style="display:none;">
                        <div class="comment-list" id="comment-list-${post.id}"></div>
                        <div class="comment-box">
                            <img src="${currentUser.profile_pic || 'https://via.placeholder.com/30'}" class="profile-pic" style="width:30px;height:30px;" onerror="this.src='https://via.placeholder.com/30'">
                            <input type="text" class="comment-input" placeholder="Write a comment..." onkeypress="if(event.key==='Enter') addComment(${post.id}, this.value)">
                        </div>
                    </div>
                </div>
            </div>
        `).join('');
    }

    async function createPost() {
        const content = document.getElementById('post-content').value;
        if (!content) return;
        await fetch('api.php?action=create_post', {
            method: 'POST',
            body: JSON.stringify({ content })
        });
        bootstrap.Modal.getInstance(document.getElementById('postModal')).hide();
        document.getElementById('post-content').value = '';
        fetchPosts();
    }

    async function toggleLike(postId) {
        await fetch(`api.php?action=toggle_like&post_id=${postId}`);
        fetchPosts();
    }

    async function toggleComments(postId) {
        const div = document.getElementById(`comments-section-${postId}`);
        if (div.style.display === 'none') {
            div.style.display = 'block';
            loadComments(postId);
        } else {
            div.style.display = 'none';
        }
    }

    async function loadComments(postId) {
        const res = await fetch(`api.php?action=fetch_comments&post_id=${postId}`);
        const comments = await res.json();
        const list = document.getElementById(`comment-list-${postId}`);
        list.innerHTML = comments.map(c => `
            <div class="comment-item">
                <img src="${c.profile_pic || 'https://via.placeholder.com/32'}" class="profile-pic me-2" style="width:32px;height:32px;" onerror="this.src='https://via.placeholder.com/32'">
                <div class="comment-bubble">
                    <div class="comment-user">${c.username}</div>
                    <div class="comment-text">${c.content}</div>
                </div>
            </div>
        `).join('');
    }

    async function addComment(postId, content) {
        if (!content) return;
        await fetch('api.php?action=add_comment', {
            method: 'POST',
            body: JSON.stringify({ post_id: postId, content })
        });
        const inputs = document.querySelectorAll(`#comments-section-${postId} .comment-input`);
        inputs.forEach(i => i.value = '');
        loadComments(postId);
    }

    async function fetchContacts() {
        const res = await fetch('api.php?action=fetch_contacts');
        const contacts = await res.json();
        const list = document.getElementById('contacts-list');
        // Only show accepted friends in contacts list
        const friends = contacts.filter(c => c.friend_status === 'accepted');
        list.innerHTML = friends.map(c => `
            <a href="#" class="sidebar-link" onclick="openChat(${c.id}, '${c.username}')">
                <img src="${c.profile_pic || 'https://via.placeholder.com/36'}" class="profile-pic me-2" onerror="this.src='https://via.placeholder.com/36'">
                <span>${c.username}</span>
            </a>
        `).join('');
    }

    async function showFriendsModal() {
        const res = await fetch('api.php?action=fetch_contacts');
        const contacts = await res.json();
        const container = document.getElementById('friends-list-container');
        container.innerHTML = contacts.map(c => {
            let actionBtn = '';
            if (!c.friend_status) {
                actionBtn = `<button class="btn btn-primary btn-sm" onclick="friendRequest(${c.id})">Add Friend</button>`;
            } else if (c.friend_status === 'pending') {
                if (c.requester_id == currentUser.id) {
                    actionBtn = `<button class="btn btn-secondary btn-sm" disabled>Request Sent</button>`;
                } else {
                    actionBtn = `<button class="btn btn-success btn-sm" onclick="friendAccept(${c.id})">Accept Request</button>`;
                }
            } else {
                actionBtn = `<span class="badge bg-light text-dark">Friends</span>`;
            }

            return `
                <div class="friend-card">
                    <div class="friend-info">
                        <img src="${c.profile_pic || 'https://via.placeholder.com/40'}" class="profile-pic" onerror="this.src='https://via.placeholder.com/40'">
                        <span class="friend-name">${c.username}</span>
                    </div>
                    <div>${actionBtn}</div>
                </div>
            `;
        }).join('');
        new bootstrap.Modal(document.getElementById('friendsModal')).show();
    }

    async function friendRequest(id) {
        await fetch(`api.php?action=friend_request&friend_id=${id}`);
        showFriendsModal();
    }

    async function friendAccept(id) {
        await fetch(`api.php?action=friend_accept&friend_id=${id}`);
        showFriendsModal();
        fetchContacts();
    }

    async function fetchNotifications() {
        const res = await fetch('api.php?action=fetch_notifications');
        const notifs = await res.json();
        const badge = document.getElementById('notif-badge');
        const unread = notifs.filter(n => !n.is_read).length;
        if (unread > 0) {
            badge.innerText = unread;
            badge.style.display = 'block';
        } else {
            badge.style.display = 'none';
        }
    }

    function showNotifications() {
        fetch('api.php?action=fetch_notifications').then(res => res.json()).then(notifs => {
            const list = notifs.map(n => {
                let text = '';
                if (n.type === 'like') text = 'liked your post';
                else if (n.type === 'comment') text = 'commented on your post';
                else if (n.type === 'message') text = 'sent you a message';
                else if (n.type === 'friend_request') text = 'sent you a friend request';
                else if (n.type === 'friend_accept') text = 'accepted your friend request';
                return `<li class="mb-2"><strong>${n.sender_name}</strong> ${text}</li>`;
            }).join('');
            Swal.fire({ title: 'Notifications', html: `<ul class="text-start" style="list-style:none; padding:0;">${list || 'No notifications'}</ul>` });
        });
    }

    function openChat(userId, username) {
        activeChatUser = userId;
        document.getElementById('chat-user-name').innerText = username;
        document.getElementById('chat-window').style.display = 'block';
        fetchMessages();
        if (window.chatInterval) clearInterval(window.chatInterval);
        window.chatInterval = setInterval(fetchMessages, 3000);
    }

    async function fetchMessages() {
        if (!activeChatUser) return;
        const res = await fetch(`api.php?action=fetch_messages&other_id=${activeChatUser}`);
        const msgs = await res.json();
        const container = document.getElementById('chat-messages');
        container.innerHTML = msgs.map(m => `
            <div class="message ${m.sender_id == currentUser.id ? 'sent' : 'received'}">${m.message}</div>
        `).join('');
        container.scrollTop = container.scrollHeight;
    }

    async function sendMessage() {
        const input = document.getElementById('chat-input');
        const message = input.value;
        if (!message) return;
        await fetch('api.php?action=send_message', {
            method: 'POST',
            body: JSON.stringify({ receiver_id: activeChatUser, message })
        });
        input.value = '';
        fetchMessages();
    }

    function closeChat() {
        document.getElementById('chat-window').style.display = 'none';
        activeChatUser = null;
        clearInterval(window.chatInterval);
    }

    async function logout() {
        await fetch('api.php?action=logout');
        location.reload();
    }
</script>

</body>
</html>
