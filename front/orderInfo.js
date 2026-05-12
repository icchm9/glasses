import showInsertPage from "./showInsertPage.js";
import showUpdatePage from "./showUpdatePage.js";
import doDelete from "./doDelete.js";

export default function orderInfo(){
    axios.get("http://localhost/MVC/glasses/server/public/index.php?action=getOrders")
    .then(res => {
        let response = res['data'];
        switch(response['status']){
            case 200:
                const rows = response['result'];
                let str = `<table>`;
                str += `<tr><td>ID</td><td>名稱</td><td><button id='newOrder'>新增</button></td></tr>`;
                rows.forEach(element => {
                    str += `<tr>`;
                    str += `<td name='id'>` + element['id'] + `</td>`;
                    str += `<td>` + element['name'] + `</td>`;
                    str += `<td><button name='update'>修改</button><button name='delete'>刪除</button></td>`;
                    str += `</tr>`;
                });
                str += `</table>`;
                document.getElementById("content").innerHTML=str;

                document.getElementById("newOrder").onclick = function(){ 
                    showInsertPage();
                };
                const ids = document.getElementsByName("id");
                const updateButtons = document.getElementsByName("update");
                const deleteButtons = document.getElementsByName("delete");

                for(let i=0; i<updateButtons.length; i++){
                    updateButtons[i].onclick = () => showUpdatePage(ids[i].innerText);
                    deleteButtons[i].onclick = () => doDelete(ids[i].innerText);
                }
                break;
            default:
                document.getElementById("content").innerHTML=response['message'];
                console.error(response);
                break;
        }
    })
    .catch(err => {
        document.getElementById("content").innerHTML=err; 
    })
}
