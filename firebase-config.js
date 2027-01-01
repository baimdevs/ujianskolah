// firebase-config.js - Konfigurasi Firebase v13.5.1 (Realtime Database)
import { initializeApp } from "https://www.gstatic.com/firebasejs/13.5.1/firebase-app.js";
import { getAnalytics } from "https://www.gstatic.com/firebasejs/13.5.1/firebase-analytics.js";
import {
  getDatabase,
  ref,
  set,
  get,
  push,
  remove,
  update,
  onValue,
  child
} from "https://www.gstatic.com/firebasejs/13.5.1/firebase-database.js";

const firebaseConfig = {
  apiKey: "AIzaSyDyJCI9Cd96KrBRA9oIeE8H2uqo14-VwsU",
  authDomain: "database-7c569.firebaseapp.com",
  databaseURL: "https://database-7c569-default-rtdb.asia-southeast1.firebasedatabase.app",
  projectId: "database-7c569",
  storageBucket: "database-7c569.firebasestorage.app",
  messagingSenderId: "865768447241",
  appId: "1:865768447241:web:eb7c67bd98123c817947d8",
  measurementId: "G-2LWSGBJ0QE"
};

const app = initializeApp(firebaseConfig);
const analytics = getAnalytics(app);
const db = getDatabase(app);

export { app, analytics, db, ref, set, get, push, remove, update, onValue, child };
