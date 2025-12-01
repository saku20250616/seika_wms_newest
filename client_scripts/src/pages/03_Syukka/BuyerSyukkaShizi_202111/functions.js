function calculateSyukkaTotal (row) {
  const totalPieces = row.stock_rows.reduce((carry, stockRow) => {
    return carry + stockRow.syukka_shizi_rows.reduce((carry1, ssRow) => {
      if (ssRow.delivery_id < 1) return carry1
      return carry1 + ssRow.allocations
        .reduce((carry2, allocation) =>
          Number(allocation.no) < 99 ? carry2 + allocation.quantity * stockRow.irisuu : carry2
        , 0)
    }, 0)
  }, 0)
  // 店舗発注の入数でケース数に換算
  return Math.floor(totalPieces / row.irisuu)
}

export { calculateSyukkaTotal }
