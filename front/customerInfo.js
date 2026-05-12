import showInsertPage from "./showInsertPage.js";
import showUpdatePage from "./showUpdatePage.js";
import doDelete from "./doDelete.js";

export default function customerInfo(){
    axios.get("http://localhost/MVC/glasses/server/public/index.php?action=getUsers")
    .then(res => {
        let response = res['data'];
        switch(response['status']){
            case 200:
                const rows = response['result'];
                let str = `<table border="1" cellpadding="5" style="border-collapse: collapse;">`;
                str += `<tr><th>顧客編號</th><th>密碼</th><th>email</th><th>電話</th><th><button id='newCustomer'>新增顧客</button></th></tr>`;
                rows.forEach(element => {
                    str += `<tr>`;
                    str += `<td name='id'>` + element['id'] + `</td>`;
                    str += `<td>` + element['password'] + `</td>`;
                    str += `<td>` + element['email'] + `</td>`;
                    str += `<td>` + element['phone'] + `</td>`;
                    str += `<td><button name='updateUser'>修改</button> <button name='deleteUser'>刪除</button></td>`;
                    str += `</tr>`;
                });
                str += `</table>`;
                document.getElementById("content").innerHTML=str;

                document.getElementById("newCustomer").onclick = function(){ 
                    showInsertPage();
                };

                const ids = document.getElementsByName("id");
                const updateButtons = document.getElementsByName("updateUser");
                for(let i=0; i<updateButtons.length; i++){
                    updateButtons[i].onclick = function(){
                        showUpdatePage(ids[i].innerText);
                    };
                }

                const deleteButtons = document.getElementsByName("deleteUser");
                for(let i=0; i<deleteButtons.length; i++){
                    deleteButtons[i].onclick = function(){
                        doDelete(ids[i].innerText);
                    };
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