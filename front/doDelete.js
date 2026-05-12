export default function showUpdatePage(id){
    let data = {
        "id": id,
    };
    //與先前一樣        

    axios.post("http://localhost/MVC/glasses/server/public/index.php?action=removeUser",Qs.stringify(data))
    .then(res => {
        let response = res['data'];
        document.getElementById("content").innerHTML = response['message'];
    })
    .catch(err => {
        document.getElementById("content").innerHTML = err;
    })          
}