export default class DetailedProgramme {
  /**
   * @param {string} name
   * @param {string} personInCharge
   * @param {*[]} modules
   *
   * @returns {DetailedProgramme}
   */
  constructor(name, personInCharge, modules) {
    this.name = name;
    this.personInCharge = personInCharge;
    this.modules = modules;
  }
}
