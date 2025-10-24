// session.js
function generateSessionID() {
  return 'SID-' + Math.random().toString(36).substr(2, 9) + '-' + Date.now();
}

function storeSession(username, role) {
  const loginTime = new Date();
  const sessionId = generateSessionID();
  const date = loginTime.toLocaleDateString();

  const session = {
    sessionId,
    username,
    role,
    loginTime: loginTime.toLocaleString(),
    logoutTime: null,
    date
  };

  let sessions = JSON.parse(localStorage.getItem("sessions")) || [];
  sessions.push(session);
  localStorage.setItem("sessions", JSON.stringify(sessions));

  sessionStorage.setItem("activeSessionId", sessionId); // store session ID for logout
}

// Call this on logout
function recordLogoutTime() {
  const sessionId = sessionStorage.getItem("activeSessionId");
  if (!sessionId) return;

  let sessions = JSON.parse(localStorage.getItem("sessions")) || [];
  sessions = sessions.map(session => {
    if (session.sessionId === sessionId && session.logoutTime === null) {
      session.logoutTime = new Date().toLocaleString();
    }
    return session;
  });

  localStorage.setItem("sessions", JSON.stringify(sessions));
}

