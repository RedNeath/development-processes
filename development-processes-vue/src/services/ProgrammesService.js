import Programme from "@/classes/Programme";
import apiClient from "./api-service/ApiClient";
import ApiDefinitionService from "./api-service/ApiDefinitionService";
import DetailedProgramme from "@/classes/DetailedProgramme.js";
import Module from "@/classes/Module.js";

/**
 * @param {string} programmeName
 * @returns {Promise<void>}
 */
export async function subscribeToProgramme(programmeName) {
  let apiDefinition = new ApiDefinitionService({successCodes: [204], warningCodes: []});

  let apiResponse = await apiClient.post(`/programmes/${programmeName}/subscribe`);
  apiDefinition.checkResponseConformity(apiResponse);
}

/**
 * @param {string} programmeName
 * @returns {Promise<void>}
 */
export async function unsubscribeFromProgramme(programmeName) {
  let apiDefinition = new ApiDefinitionService({successCodes: [204], warningCodes: []});

  let apiResponse = await apiClient.delete(`/programmes/${programmeName}/unsubscribe`);
  apiDefinition.checkResponseConformity(apiResponse);
}

/**
 * @returns {Promise<Programme[]>}
 */
export async function listSubscribedProgrammes() {
  let apiDefinition = new ApiDefinitionService({successCodes: [200], warningCodes: []});

  let apiResponse = await apiClient.get("/programmes/subscribed");

  apiDefinition.checkResponseConformity(apiResponse);

  let programmes = [];
  apiResponse.data.forEach(prg => programmes.push(new Programme(prg.name)));
  return programmes;
}

/**
 * @returns {Promise<Programme[]>}
 */
export async function listUnsubscribedProgrammes() {
  let apiDefinition = new ApiDefinitionService({successCodes: [200], warningCodes: []});

  let apiResponse = await apiClient.get("/programmes/unsubscribed");

  apiDefinition.checkResponseConformity(apiResponse);

  let programmes = [];
  apiResponse.data.forEach(prg => programmes.push(new Programme(prg.name)));
  return programmes;
}

/**
 * @param {string} moduleName
 * @returns {Promise<DetailedProgramme>}
 */
export async function getProgrammeDetails(moduleName) {
  let apiDefinition = new ApiDefinitionService({successCodes: [200], warningCodes: []});

  let apiResponse = await apiClient.get(`/programmes/${moduleName}`);
  apiDefinition.checkResponseConformity(apiResponse);

  let data = apiResponse.data;
  let modules = [];
  data.modules.forEach(mdl => modules.push(new Module(mdl.name)));

  return new DetailedProgramme(data.name, data.personInCharge, modules);
}
