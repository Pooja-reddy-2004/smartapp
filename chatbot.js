let faqData = {};

function loadFAQs() {
  const xhttp = new XMLHttpRequest();
  xhttp.onreadystatechange = function () {
    if (this.readyState === 4 && this.status === 200) {
      const xml = this.responseXML;
      const faqs = xml.getElementsByTagName("faq");

      for (let i = 0; i < faqs.length; i++) {
        const question = faqs[i].getElementsByTagName("question")[0].textContent.toLowerCase();
        const answer = faqs[i].getElementsByTagName("answer")[0].textContent;
        faqData[question] = answer;
      }
    }
  };
  xhttp.open("GET", "faq.xml", true);
  xhttp.send();
}

function filterFAQs() {
  const input = document.getElementById("searchBox").value.toLowerCase();
  const list = document.getElementById("faqList");
  const answerBox = document.getElementById("answerBox");
  list.innerHTML = "";
  answerBox.innerHTML = "";

  Object.keys(faqData).forEach(question => {
    if (question.includes(input)) {
      const li = document.createElement("li");
      li.textContent = question;
      li.onclick = () => {
        answerBox.innerHTML = "🤖 " + faqData[question];
      };
      list.appendChild(li);
    }
  });

  if (input === "") {
    list.innerHTML = "";
    answerBox.innerHTML = "";
  }
}

window.onload = loadFAQs;
