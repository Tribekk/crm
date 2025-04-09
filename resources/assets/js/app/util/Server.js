import axios from "axios";
import qs from 'qs';

/**
 * Класс для работы с запросами к серверу.
 */
export default class Server {

  static axios;

  static Init() {

    this.axios = axios.create();

    this.axios.defaults.withCredentials = true;
    this.axios.defaults.baseURL = `/api`;
  }

  static post(url, data) {
    return this.axios.post(url, data);
  }

  static get(url, config) {
    return this.axios.get(url, config).catch((error) => {
      if ((error.response?.status ?? null) === 403) {
        window.location.href = '/app/error/403';
      }
      return Promise.reject(error);
    })
  }

  static getSerializer(url, params) {
    this.axios.defaults.paramsSerializer = params => {
      return qs.stringify(params);
    };

    return this.axios.get(url, {params: params}).catch((error) => {
      if ((error.response?.status ?? null) === 403) {
        window.location.href = '/app/error/403';
      }
      return Promise.reject(error);
    })
  }

  static patch(url, data, config) {
    return this.axios.patch(url, data, config);
  }

  static put(url, data) {
    return this.axios.put(url, data);
  }

  static delete(url, config) {
    return this.axios.delete(url, config);
  }

  static all(values) {
    return this.axios.all(values);
  }

  static download(url, filename = null) {
    this.axios.get(url, {responseType: 'blob'}).then(response => {
      const url = window.URL.createObjectURL(new Blob([response.data]));
      const link = document.createElement('a');
      link.href = url;
      const name = filename !== null ? filename : response.headers["content-disposition"].split("filename=")[1]
      link.setAttribute('download', name);
      document.body.appendChild(link);
      link.click();
    });
  }

  static downloadUrl(endpoint, params) {
    if (!params) return endpoint;
    endpoint = !/^\//.test(endpoint) ? `/${endpoint}` : endpoint
    return `${endpoint}?` + qs.stringify(params);
  }
}
