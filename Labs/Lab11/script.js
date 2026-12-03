// Student ID: 2306042
// Name: Mawaddah Asiri
// CPIT-405 Lab 11 - request data.php with Ajax and print the JSON in the console

const PHP_URL = "data.php";
// GitHub Pages cannot run PHP, so if data.php is not executed we load the
// same JSON that data.php produces (saved as data.json).
const FALLBACK_URL = "data.json";

const statusEl = document.getElementById("status");
const table = document.getElementById("resultTable");

function showResult(data, source) {
    console.log("Response from " + source + ":", JSON.stringify(data));
    console.log(data);
    console.table(data);

    const tbody = table.querySelector("tbody");
    tbody.innerHTML = "";
    data.forEach((row) => {
        const tr = document.createElement("tr");
        const nameTd = document.createElement("td");
        const totalTd = document.createElement("td");
        nameTd.textContent = row.name;
        totalTd.textContent = row.total;
        tr.append(nameTd, totalTd);
        tbody.appendChild(tr);
    });
    table.hidden = false;
    statusEl.className = "status ok";
    statusEl.textContent = "Loaded from " + source + " — check the console (F12).";
}

function showError(message) {
    console.error(message);
    table.hidden = true;
    statusEl.className = "status error";
    statusEl.textContent = "Request failed: " + message;
}

// 1) XMLHttpRequest
function loadWithXHR(url = PHP_URL) {
    const xhr = new XMLHttpRequest();
    xhr.open("GET", url);
    xhr.onload = function () {
        if (xhr.status === 200) {
            try {
                showResult(JSON.parse(xhr.responseText), url + " (XHR)");
            } catch (e) {
                if (url === PHP_URL) return loadWithXHR(FALLBACK_URL);
                showError("Response is not valid JSON");
            }
        } else if (url === PHP_URL) {
            loadWithXHR(FALLBACK_URL);
        } else {
            showError("HTTP status " + xhr.status);
        }
    };
    xhr.onerror = function () {
        showError("Network error");
    };
    xhr.send();
}

// 2) Fetch with async/await
async function loadWithFetch() {
    try {
        let source = PHP_URL;
        let response = await fetch(PHP_URL);
        let data;
        try {
            if (!response.ok) throw new Error();
            data = await response.json();
        } catch {
            source = FALLBACK_URL;
            response = await fetch(FALLBACK_URL);
            if (!response.ok) throw new Error("HTTP status " + response.status);
            data = await response.json();
        }
        showResult(data, source + " (Fetch)");
    } catch (error) {
        showError(error.message);
    }
}

document.getElementById("xhrBtn").addEventListener("click", () => loadWithXHR());
document.getElementById("fetchBtn").addEventListener("click", loadWithFetch);
