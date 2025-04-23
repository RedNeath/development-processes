export default class Trophy {
  /**
   * @param {number} id
   * @param {string} name
   * @param {number} earningDate
   * @param {string} type
   *
   * @returns {Trophy}
   */
  constructor(id, name, earningDate, type) {
    this.id = id;
    this.name = name;
    this.earningDate = earningDate;
    this.type = type;
  }
}
