fetch(`https://${document.body.dataset.http-host}${document.body.dataset.request-uri}api/create.php`, {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json'
    },
    body: JSON.stringify(
        {
            "user": {
                "name": "Abdallah",
                "country": "Egypt",
                "gender": "Male"
            }
        }
    )
})
.then(response => response.json())
.then(data => console.log(data))
.then(error => console.log("Error: ", error));