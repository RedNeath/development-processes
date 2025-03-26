import Programme from "@/classes/Programme";
import apiClient from "./api-service/ApiClient";
import ApiDefinitionService from "./api-service/ApiDefinitionService";

export async function subscribeToProgramme(programmeName) {
  let apiDefinition = new ApiDefinitionService({successCodes: [204], warningCodes: []});

  let apiResponse = await apiClient.post(`/programmes/${programmeName}/subscribe`);
  apiDefinition.checkResponseConformity(apiResponse);
}

export async function unsubscribeFromProgramme(programmeName) {
  let apiDefinition = new ApiDefinitionService({successCodes: [204], warningCodes: []});

  let apiResponse = await apiClient.delete(`/programmes/${programmeName}/unsubscribe`);
  apiDefinition.checkResponseConformity(apiResponse);
}

export async function listSubscribedProgrammes() {
  let apiDefinition = new ApiDefinitionService({successCodes: [200], warningCodes: []});

  let apiResponse = await apiClient.get("/programmes/subscribed");

  apiDefinition.checkResponseConformity(apiResponse);

  let programmes = [];
  apiResponse.data.forEach(prg => programmes.push(new Programme(prg.name)));
  return programmes;
}
