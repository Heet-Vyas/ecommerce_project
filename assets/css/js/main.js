function ajaxPost(url, data, callback) {
    fetch(url, {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: new URLSearchParams(data)
    })
    .then(res => res.text())
    .then(data => callback(data));
}
