import axios from "axios";

const API = axios.create({
  baseURL: "http:// 192.168.88.233:3000/api", // ⚠️ cambia por la IP local de tu PC
});

export default API;
