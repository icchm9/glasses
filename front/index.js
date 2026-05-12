import startPage from './startPage.js';
import customerInfo from './customerInfo.js';
import frameInfo from './frameInfo.js';
import lensInfo from './lensInfo.js';
import orderInfo from './orderInfo.js';

window.onload = function () {
    document.getElementById("root").innerHTML = startPage();

    document.getElementById("customer").onclick = function () {
        customerInfo();
    };

    document.getElementById("frame").onclick = function () {
        frameInfo();
    };

    document.getElementById("lens").onclick = function () {
        lensInfo();
    };

    document.getElementById("order").onclick = function () {
        orderInfo();
    };
};
