import WarningError from '@/services/api-service/WarningError.js';

export default class ApiDefinitionService {
  /**
   * @param {Object} codes
   * @param {Array} codes.successCodes
   * @param {Array} codes.warningCodes
   */
  constructor(codes) {
    this.successCodes = codes.successCodes;
    this.warningCodes = codes.warningCodes;
  }

  /**
   * Vérifie que la réponse est conforme selon le contrat d'interface avec le
   * backend.
   *
   * @param {AxiosResponse} response
   */
  checkResponseConformity(response) {
    if (this.warningCodes.find((wcd) => wcd === response.status)) {
      throw new WarningError('apiDefinition.warningMessage');
    } else if (!this.successCodes.find((scd) => scd === response.status)) {
      throw new Error('apiDefinition.errorMessage');
    }
  }
}
