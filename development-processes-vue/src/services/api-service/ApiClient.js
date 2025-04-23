import axios from 'axios';
import AccessToken from '@/classes/authentication/AccessToken.js';
import {getRefreshGoogleAccessToken} from '@/services/GoogleAuthenticationService.js';
import Router from '@/router/index.js';

const apiClient = axios.create({
  baseURL: import.meta.env.VITE_API_ROOT,
});

/**
 * @returns {boolean}
 */
function isTokenExpired() {
  let jsonToken = localStorage.getItem('access_token');
  if (jsonToken === null) return false; // On ne veut pas forcer la connexion s'il n'y a pas de token du tout

  let token = new AccessToken(JSON.parse(jsonToken));
  return token.expiryDate * 1000 <= new Date().getTime();
}

/**
 * @returns {Promise<void>}
 */
async function refreshToken() {
  let token = await getRefreshGoogleAccessToken();
  localStorage.setItem('access_token', JSON.stringify(token));
}

apiClient.interceptors.request.use(
  async (config) => {
    let jsonToken = localStorage.getItem('access_token');

    if (config.url !== "/refresh-google-access-token" && isTokenExpired()) {
      await refreshToken();
    }

    if (jsonToken !== null) {
      // On ajoute le header d'authentification
      let token = new AccessToken(JSON.parse(jsonToken));
      config.headers['x-authorization'] = token.accessToken;
    }

    return config;
  },
  (error) => {
    return Promise.reject(error);
  },
);

apiClient.interceptors.response.use(
  (response) => {
    return response;
  },
  (error) => {
    if (error.response && error.response.status === 401) {
      return Router.push({name: 'home'});
    }

    return Promise.reject(error);
  },
);

export default apiClient;
