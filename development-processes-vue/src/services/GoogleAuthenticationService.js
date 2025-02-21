import GoogleAuthentication from '@/classes/authentication/GoogleAuthentication.js';
import AccessToken from '@/classes/authentication/AccessToken.js';
import apiClient from '@/services/api-service/ApiClient.js';
import ApiDefinitionService from '@/services/api-service/ApiDefinitionService.js';
import Router from '@/router/index.js';

const baseUrl = import.meta.env.VITE_APP_ROOT;

/**
 * Indique si l'utilisateur est connecté via Google ou non.
 *
 * @returns {boolean}
 */
export function isConnected() {
  return localStorage.getItem('access_token') !== null;
}

/**
 * Renvoie l'url à utiliser pour se connecter via Google.
 *
 * @returns {Promise<GoogleAuthentication>} L'url d'authentification Google.
 */
export async function getGoogleAuthenticationUrl() {
  let redirectUri =
    baseUrl + Router.getRoutes().find((rrd) => rrd.name === 'signInWithGoogle').path;
  let apiDefinition = new ApiDefinitionService({ successCodes: [200], warningCodes: [] });

  let apiResponse = await apiClient.get('/google-auth-url', {
    params: { redirect_uri: redirectUri },
  });
  apiDefinition.checkResponseConformity(apiResponse);

  return new GoogleAuthentication(apiResponse.data);
}

/**
 * Renvoie le token d'accès Google de la connexion correspondant au code donné.
 *
 * @param {String} code Le code fourni par Google pour authentifier la connexion.
 * @returns {Promise<AccessToken>} L'access token Google. Pour des raisons de
 * confidentialité, aucune donnée personnelle de l'utilisateur n'est remontée
 * jusqu'à l'interface.
 */
export async function getGoogleAccessToken(code) {
  let redirectUri =
    baseUrl + Router.getRoutes().find((rrd) => rrd.name === 'signInWithGoogle').path;
  let apiDefinition = new ApiDefinitionService({ successCodes: [200], warningCodes: [] });

  let apiResponse = await apiClient.get('/google-access-token', {
    params: {
      redirect_uri: redirectUri,
      code: code,
    },
  });
  apiDefinition.checkResponseConformity(apiResponse);

  return new AccessToken(apiResponse.data);
}

/**
 * Rafraîchit le token d'accès Google en cas d'expiration.
 *
 * @returns {Promise<AccessToken>} L'access token Google. Pour des raisons de
 * confidentialité, aucune donnée personnelle de l'utilisateur n'est remontée
 * jusqu'à l'interface.
 */
export async function getRefreshGoogleAccessToken() {
  let redirectUri =
    baseUrl + Router.getRoutes().find((rrd) => rrd.name === 'signInWithGoogle').path;
  let apiDefinition = new ApiDefinitionService({ successCodes: [200], warningCodes: [] });

  let apiResponse = await apiClient.get('/refresh-google-access-token', {
    params: {
      redirect_uri: redirectUri,
    },
  });
  apiDefinition.checkResponseConformity(apiResponse);

  return new AccessToken(apiResponse.data);
}
