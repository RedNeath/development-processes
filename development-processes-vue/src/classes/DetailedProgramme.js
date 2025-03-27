export default class DetailedProgramme {
  /**
   * @param {string} name
   * @param {string} personInCharge
   * @param {Array} modules
   */
  constructor(name, personInCharge, modules) {
    this.name = name;
    this.personInCharge = personInCharge;
    this.modules = modules;
  }
}
