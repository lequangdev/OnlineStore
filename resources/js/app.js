import './bootstrap';
import axios from 'axios';
import { createApp } from 'vue'

window.axios = axios
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest'