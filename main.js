document.addEventListener("DOMContentLoaded", () => {
    let vform = document.querySelector("#vform")
    let msgbox = document.querySelector("#msgbox")
    let input = document.querySelector("#name");
    vform.addEventListener("submit", (e) => {
        e.preventDefault()
    })
    input.addEventListener("input", (e) => {
        console.log(e.target.value)
        handleForm()
    });
    function handleForm() {
        let fdata = new FormData(vform)
        let name = fdata.get("name");
        let err = 0

        if (name.trim() == "") {
            err++
            msgbox.innerText="empty name"
        }

        if (err == 0) {
            const xhr = new XMLHttpRequest();

            xhr.open("POST", "fetch.php")

            xhr.onload = function () {
                if (xhr.status == 200) {
                    let res = JSON.parse(this.responseText)
                    msgbox.innerText = res.Message
                }
                if (xhr.status == 409) {
                    let res = JSON.parse(this.responseText)
                    msgbox.innerText = res.Message
                }
            }
            xhr.send(fdata);
        }

    }
})