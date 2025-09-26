SELECT
    p.nome_produto,
    SUM(v.quantidade) AS quantidade_total_vendida
FROM
    produtos p
JOIN
    vendas v ON p.id = v.produto_id
GROUP BY
    p.nome_produto
ORDER BY
    quantidade_total_vendida DESC;