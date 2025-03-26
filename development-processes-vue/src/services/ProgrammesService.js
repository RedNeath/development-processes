import apiClient from "./api-service/ApiClient";
import ApiDefinitionService from "./api-service/ApiDefinitionService";

export async function subscribeToProgramme(programmeName) {
    let apiDefinition = new ApiDefinitionService({ successCodes: [204], warningCodes: [] });

    let apiResponse = await apiClient.post(`/programmes/${programmeName}/subscribe`);
    apiDefinition.checkResponseConformity(apiResponse);
}
